<?php

namespace App\Http\Livewire\Configuration;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class Users extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $statusFilter = '';
    public $userId;
    public $name = '';
    public $email = '';
    public $status = 'Active';
    public $password = '';
    public $password_confirmation = '';
    public $selectedRoles = [];
    public $showForm = false;

    public function boot()
    {
        abort_unless(Auth::check() && Auth::user()->status === 'Active' && Auth::user()->hasPermission('manage-users'), 403);
        app(\App\Services\ProductEntitlements::class)->ensureModule('core-school-operations');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function createUser()
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function editUser($id)
    {
        $user = User::with('accessRoles')->findOrFail($id);
        abort_if($user->isSuperAdmin() && ! Auth::user()->isSuperAdmin(), 403);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->status = $user->status ?: 'Active';
        $this->selectedRoles = $user->accessRoles->pluck('id')->map(fn ($id) => (string) $id)->all();
        $this->password = '';
        $this->password_confirmation = '';
        $this->showForm = true;
        $this->resetValidation();
    }

    public function saveUser()
    {
        $editing = (bool) $this->userId;
        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->userId)],
            'status' => ['required', Rule::in(['Active', 'Inactive', 'Suspended'])],
            'selectedRoles' => ['array'],
            'selectedRoles.*' => ['integer', 'exists:roles,id'],
            'password' => [$editing ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ]);

        $selectedRoleIds = array_map('intval', $data['selectedRoles'] ?? []);
        $existingUser = $editing ? User::with('accessRoles')->findOrFail($this->userId) : null;
        abort_if($existingUser && $existingUser->isSuperAdmin() && ! Auth::user()->isSuperAdmin(), 403);
        $roleAssignmentsChanged = ! $editing
            ? count($selectedRoleIds) > 0
            : $existingUser->accessRoles->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->all() !== collect($selectedRoleIds)->sort()->values()->all();
        if ($roleAssignmentsChanged && ! Auth::user()->hasPermission('assign-user-roles')) {
            $this->addError('selectedRoles', 'You do not have permission to change staff role assignments.');
            return;
        }
        if (! Auth::user()->isSuperAdmin() && Role::whereIn('id', $selectedRoleIds)->where('slug', 'superadmin')->exists()) {
            $this->addError('selectedRoles', 'Only a platform superadmin may assign the superadmin role.');
            return;
        }
        if ($editing && $existingUser->status === 'Active' && $existingUser->hasAccessRole('admin')
            && ($data['status'] !== 'Active' || ! Role::whereIn('id', $selectedRoleIds)->where('slug', 'admin')->exists())) {
            $activeAdmins = User::where('status', 'Active')->whereHas('accessRoles', fn ($query) => $query->where('slug', 'admin'))->count();
            if ($activeAdmins <= 1) {
                $this->addError('selectedRoles', 'At least one active school administrator must remain assigned.');
                return;
            }
        }
        if ($editing && $existingUser->isSuperAdmin()
            && ($data['status'] !== 'Active' || ! Role::whereIn('id', $selectedRoleIds)->where('slug', 'superadmin')->exists())) {
            $activeSuperadmins = User::where('status', 'Active')->whereHas('accessRoles', fn ($query) => $query->where('slug', 'superadmin'))->count();
            if ($activeSuperadmins <= 1) {
                $this->addError('status', 'At least one active platform superadmin must remain.');
                return;
            }
        }

        if ($editing && (int) $this->userId === (int) Auth::id() && $data['status'] !== 'Active') {
            $this->addError('status', 'You cannot deactivate your own account.');
            return;
        }
        $attributes = [
            'name' => $data['name'],
            'email' => $data['email'],
            'status' => $data['status'],
        ];
        if ($data['password']) {
            $attributes['password'] = Hash::make($data['password']);
        }

        $save = function () use ($editing, $attributes, $data, $selectedRoleIds) {
            $user = $editing ? User::findOrFail($this->userId) : new User();
            $user->fill(collect($attributes)->except('status')->all());
            $user->forceFill(['status' => $data['status']]);
            if (!$editing) {
                $user->role = 'staff';
                $user->email_verified_at = now();
            }
            $user->save();
            $user->accessRoles()->sync($selectedRoleIds);

            return $user;
        };

        $adminRoleId = Role::where('slug', 'admin')->value('id');
        $addingAdministrator = $adminRoleId && in_array((int) $adminRoleId, $selectedRoleIds, true)
            && ! ($existingUser && $existingUser->hasAccessRole('admin'));
        $addingAdministrator
            ? app(\App\Services\RegistrationLimit::class)->register('edunexa.limit.max_administrators', $save)
            : $save();

        $this->resetForm();
        session()->flash('success', $editing ? 'User updated successfully.' : 'User created successfully.');
    }

    public function deleteUser($id)
    {
        if ((int) $id === (int) Auth::id()) {
            session()->flash('error', 'You cannot delete your own account.');
            return;
        }

        $user = User::findOrFail($id);
        abort_if($user->isSuperAdmin() && ! Auth::user()->isSuperAdmin(), 403, 'Only a platform superadmin may delete a superadmin account.');
        if ($user->status === 'Active' && $user->isSuperAdmin()) {
            $activeSuperadmins = User::where('status', 'Active')->whereHas('accessRoles', fn ($query) => $query->where('slug', 'superadmin'))->count();
            if ($activeSuperadmins <= 1) {
                session()->flash('error', 'At least one active platform superadmin must remain.');
                return;
            }
        }
        if ($user->status === 'Active' && $user->hasAccessRole('admin')) {
            $activeAdmins = User::where('status', 'Active')->whereHas('accessRoles', fn ($query) => $query->where('slug', 'admin'))->count();
            if ($activeAdmins <= 1) {
                session()->flash('error', 'At least one active school administrator must remain.');
                return;
            }
        }
        try {
            DB::transaction(function () use ($user) {
                $user->accessRoles()->detach();
                $user->directPermissions()->detach();
                $user->delete();
            });
            session()->flash('success', 'User deleted successfully.');
        } catch (QueryException $exception) {
            session()->flash('error', 'This account is linked to school records and cannot be deleted. Suspend it instead.');
        }
    }

    public function resetForm()
    {
        $this->reset(['userId', 'name', 'email', 'password', 'password_confirmation', 'selectedRoles', 'showForm']);
        $this->status = 'Active';
        $this->resetValidation();
    }

    public function render()
    {
        $users = User::with('accessRoles')
            ->when(trim($this->search), function ($query) {
                $term = '%'.trim($this->search).'%';
                $query->where(function ($query) use ($term) {
                    $query->where('name', 'like', $term)->orWhere('email', 'like', $term)->orWhere('role', 'like', $term);
                });
            })
            ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.configuration.users', [
            'users' => $users,
            'roles' => Role::when(! Auth::user()->isSuperAdmin(), fn ($query) => $query->where('slug', '!=', 'superadmin'))
                ->orderBy('name')->get(),
        ]);
    }
}
