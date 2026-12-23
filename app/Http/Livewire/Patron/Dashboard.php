<?php

namespace App\Http\Livewire\Patron;

use App\Models\Section;
use Livewire\Component;

class Dashboard extends Component
{
    public $sections;

    public function boot()
    {
        abort_unless(auth()->check() && auth()->user()->hasPermission('view-school-analytics'), 403);
        app(\App\Services\ProductEntitlements::class)->ensureModule('core-school-operations');
    }

    public function mount()
    {
        $this->sections = Section::with(['sectionClasses.sectionClassStudents.student', 'sectionClasses.sectionClassSubjects', 'sectionClasses.sectionClassTeachers'])
            ->orderBy('name')
            ->get();
    }

    public function render()
    {
        return view('livewire.patron.dashboard', ['sections' => $this->sections]);
    }
}
