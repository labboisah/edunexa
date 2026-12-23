<?php

namespace App\Http\Livewire\Configuration;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Str;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class AccessControl extends Component
{
    public $activeTab = 'roles';
    public $search = '';
    public $roleId;
    public $roleName = '';
    public $roleSlug = '';
    public $roleDescription = '';
    public $permissionId;
    public $permissionName = '';
    public $permissionSlug = '';
    public $permissionDescription = '';
    public $permissionSchoolAssignable = true;
    public $selectedRoleId;
    public $selectedUserId;

    protected $queryString = ['activeTab' => ['except' => 'roles']];

    public function boot()
    {
        $user = Auth::user();
        abort_unless($user && $user->status === 'Active' && (
            $user->isSuperAdmin()
            || $user->hasPermission('manage-roles')
            || $user->hasPermission('assign-user-roles')
        ), 403);
        app(\App\Services\ProductEntitlements::class)->ensureModule('core-school-operations');
    }

    public function mount($activeTab = 'roles')
    {
        $this->activeTab = $activeTab;
        $this->selectedRoleId = optional(Role::orderBy('name')->first())->id;
        $this->selectedUserId = optional(User::orderBy('name')->first())->id;
    }

    public function selectTab($tab)
    {
        abort_unless(in_array($tab, ['roles', 'permissions', 'role-permissions', 'user-access'], true), 404);
        if ($tab === 'permissions') {
            $this->authorizePermissionCatalog();
        } elseif (in_array($tab, ['roles', 'role-permissions'], true)) {
            $this->authorizeRoleManagement();
        } else {
            $this->authorizeRoleAssignment();
        }
        $this->activeTab = $tab;
        $this->search = '';
        $this->resetValidation();
    }

    public function updatedRoleName($value)
    {
        if (!$this->roleId) {
            $this->roleSlug = Str::slug($value);
        }
    }

    public function updatedPermissionName($value)
    {
        if (!$this->permissionId) {
            $this->permissionSlug = Str::slug($value);
        }
    }

    public function saveRole()
    {
        $this->authorizeRoleManagement();
        $data = $this->validate([
            'roleName' => 'required|string|max:100|unique:roles,name,'.($this->roleId ?: 'NULL'),
            'roleSlug' => 'required|alpha_dash|max:100|unique:roles,slug,'.($this->roleId ?: 'NULL'),
            'roleDescription' => 'nullable|string|max:1000',
        ]);

        if ($this->roleId) {
            $existingRole = Role::findOrFail($this->roleId);
            abort_unless(Str::lower($data['roleSlug']) === $existingRole->slug, 422, 'Role slugs cannot be changed after creation.');
            abort_if(! Auth::user()->isSuperAdmin() && $this->isReservedRoleSlug($existingRole->slug), 403, 'This built-in role can only be changed by a platform superadmin.');
        } elseif (! Auth::user()->isSuperAdmin()) {
            abort_if($this->isReservedRoleSlug(Str::lower($data['roleSlug'])), 403, 'This built-in role can only be changed by a platform superadmin.');
        }

        Role::updateOrCreate(['id' => $this->roleId], [
            'name' => $data['roleName'],
            'slug' => Str::lower($data['roleSlug']),
            'description' => $data['roleDescription'] ?: null,
        ]);
        $this->resetRoleForm();
        session()->flash('success', 'Role saved successfully.');
    }

    public function editRole($id)
    {
        $this->authorizeRoleManagement();
        $role = Role::findOrFail($id);
        abort_if(! Auth::user()->isSuperAdmin() && $this->isReservedRoleSlug($role->slug), 403);
        $this->roleId = $role->id;
        $this->roleName = $role->name;
        $this->roleSlug = $role->slug;
        $this->roleDescription = $role->description;
    }

    public function deleteRole($id)
    {
        $this->authorizeRoleManagement();
        $role = Role::findOrFail($id);
        abort_if($this->isReservedRoleSlug($role->slug), 403, 'Built-in roles cannot be deleted.');
        $role->delete();
        if ((int) $this->selectedRoleId === (int) $id) {
            $this->selectedRoleId = optional(Role::orderBy('name')->first())->id;
        }
        $this->resetRoleForm();
        session()->flash('success', 'Role and its assignments were removed.');
    }

    public function resetRoleForm()
    {
        $this->reset(['roleId', 'roleName', 'roleSlug', 'roleDescription']);
        $this->resetValidation();
    }

    public function savePermission()
    {
        $this->authorizePermissionCatalog();
        $data = $this->validate([
            'permissionName' => 'required|string|max:100|unique:permissions,name,'.($this->permissionId ?: 'NULL'),
            'permissionSlug' => 'required|alpha_dash|max:100|unique:permissions,slug,'.($this->permissionId ?: 'NULL'),
            'permissionDescription' => 'nullable|string|max:1000',
            'permissionSchoolAssignable' => 'required|boolean',
        ]);

        if ($this->permissionId) {
            $existingPermission = Permission::findOrFail($this->permissionId);
            abort_unless(Str::lower($data['permissionSlug']) === $existingPermission->slug, 422, 'Permission slugs are referenced by application code and cannot be changed after creation.');
        }

        Permission::updateOrCreate(['id' => $this->permissionId], [
            'name' => $data['permissionName'],
            'slug' => Str::lower($data['permissionSlug']),
            'description' => $data['permissionDescription'] ?: null,
            'school_assignable' => (bool) $data['permissionSchoolAssignable'] && Str::lower($data['permissionSlug']) !== 'manage-permission-catalog',
        ]);
        $this->resetPermissionForm();
        session()->flash('success', 'Permission saved successfully.');
    }

    public function editPermission($id)
    {
        $this->authorizePermissionCatalog();
        $permission = Permission::findOrFail($id);
        $this->permissionId = $permission->id;
        $this->permissionName = $permission->name;
        $this->permissionSlug = $permission->slug;
        $this->permissionDescription = $permission->description;
        $this->permissionSchoolAssignable = (bool) $permission->school_assignable;
    }

    public function deletePermission($id)
    {
        $this->authorizePermissionCatalog();
        abort_if(Permission::whereKey($id)->where('slug', 'manage-permission-catalog')->exists(), 403, 'The permission-catalog authority cannot be deleted.');
        Permission::findOrFail($id)->delete();
        $this->resetPermissionForm();
        session()->flash('success', 'Permission and its assignments were removed.');
    }

    public function resetPermissionForm()
    {
        $this->authorizePermissionCatalog();
        $this->reset(['permissionId', 'permissionName', 'permissionSlug', 'permissionDescription']);
        $this->permissionSchoolAssignable = true;
        $this->resetValidation();
    }

    public function toggleRolePermission($permissionId)
    {
        $this->authorizeRoleManagement();
        $role = Role::findOrFail($this->selectedRoleId);
        abort_if($role->slug === 'superadmin', 403, 'Superadmin receives platform access through its protected role.');
        abort_if(! Auth::user()->isSuperAdmin() && $this->isReservedRoleSlug($role->slug), 403);
        $permission = Permission::findOrFail($permissionId);
        abort_unless($permission->school_assignable, 403, 'This permission is not assignable to school roles.');
        $role->permissions()->toggle($permission->id);
    }

    public function toggleUserRole($roleId)
    {
        $this->authorizeRoleAssignment();
        $user = User::with('accessRoles')->findOrFail($this->selectedUserId);
        $role = Role::findOrFail($roleId);
        abort_if($user->isSuperAdmin() && ! Auth::user()->isSuperAdmin(), 403, 'Only a platform superadmin may change a superadmin account.');
        abort_if($role->slug === 'superadmin' && ! Auth::user()->isSuperAdmin(), 403);

        $currentlyAssigned = $user->accessRoles->contains('id', $role->id);
        if ($currentlyAssigned && $role->slug === 'superadmin' && $user->status === 'Active') {
            $activeSuperadmins = User::where('status', 'Active')->whereHas('accessRoles', fn ($query) => $query->where('slug', 'superadmin'))->count();
            abort_if($activeSuperadmins <= 1, 422, 'At least one active platform superadmin must remain assigned.');
        }
        if ($currentlyAssigned && $role->slug === 'admin' && $user->status === 'Active') {
            $activeAdmins = User::where('status', 'Active')->whereHas('accessRoles', function ($query) {
                $query->where('slug', 'admin');
            })->count();
            abort_if($activeAdmins <= 1, 422, 'At least one active school administrator must remain assigned.');
        }

        if (! $currentlyAssigned && $role->slug === 'admin') {
            app(\App\Services\RegistrationLimit::class)->register(
                'edunexa.limit.max_administrators',
                fn () => $user->accessRoles()->attach($role->id),
            );
        } else {
            $user->accessRoles()->toggle($role->id);
        }
    }

    public function toggleUserPermission($permissionId)
    {
        $this->authorizePermissionCatalog();
        $permission = Permission::findOrFail($permissionId);
        abort_unless($permission->school_assignable, 403, 'Platform-only permissions cannot be assigned directly.');
        User::findOrFail($this->selectedUserId)->directPermissions()->toggle($permission->id);
    }

    public function render()
    {
        $term = trim($this->search);
        $roles = Role::withCount(['permissions', 'users'])
            ->when($term, fn ($query) => $query->where('name', 'like', "%{$term}%")->orWhere('slug', 'like', "%{$term}%"))
            ->orderBy('name')->get();
        $permissions = Permission::withCount('roles')
            ->when(! Auth::user()->isSuperAdmin(), fn ($query) => $query->where('school_assignable', true))
            ->when($term, fn ($query) => $query->where('name', 'like', "%{$term}%")->orWhere('slug', 'like', "%{$term}%"))
            ->orderBy('name')->get();
        $users = User::when($term, fn ($query) => $query->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%"))
            ->orderBy('name')->limit(100)->get();

        $selectedRole = $this->selectedRoleId ? Role::with('permissions')->find($this->selectedRoleId) : null;
        $selectedUser = $this->selectedUserId ? User::with(['accessRoles.permissions', 'directPermissions'])->find($this->selectedUserId) : null;

        $canManageCatalog = Auth::user()->isSuperAdmin();
        $canManageRoles = $canManageCatalog || Auth::user()->hasPermission('manage-roles');
        $canAssignRoles = $canManageCatalog || Auth::user()->hasPermission('assign-user-roles');

        return view('livewire.configuration.access-control', compact('roles', 'permissions', 'users', 'selectedRole', 'selectedUser', 'canManageCatalog', 'canManageRoles', 'canAssignRoles'));
    }

    private function authorizePermissionCatalog(): void
    {
        abort_unless(Auth::check() && Auth::user()->status === 'Active' && Auth::user()->isSuperAdmin(), 403);
    }

    private function authorizeRoleManagement(): void
    {
        abort_unless(Auth::check() && Auth::user()->status === 'Active'
            && (Auth::user()->isSuperAdmin() || Auth::user()->hasPermission('manage-roles')), 403);
    }

    private function authorizeRoleAssignment(): void
    {
        abort_unless(Auth::check() && Auth::user()->status === 'Active'
            && (Auth::user()->isSuperAdmin() || Auth::user()->hasPermission('assign-user-roles')), 403);
    }

    private function isReservedRoleSlug(string $slug): bool
    {
        return in_array($slug, [
            'superadmin', 'admin', 'head', 'mentor', 'admission_officer', 'exam_officer',
            'finance_officer', 'teacher', 'guardian', 'staff',
        ], true);
    }
}
