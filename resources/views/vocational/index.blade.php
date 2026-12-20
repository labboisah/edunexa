@extends('layouts.app')
@section('title', 'Vocational Learning')
@section('content')
<div class="container-fluid py-4">
    <h1 class="h3 mb-4">Vocational learning</h1>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif

    @if(Auth::user()->hasPermission('manage-subjects'))
    <div class="card mb-4">
        <div class="card-header">Add a skill</div>
        <div class="card-body">
            <form method="post" action="{{ route('vocational.skills.store') }}">@csrf
                <div class="form-row">
                    <div class="form-group col-md-4"><label>Skill name</label><input name="name" class="form-control" required maxlength="150"></div>
                    <div class="form-group col-md-4"><label>Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                    <div class="form-group col-md-4"><label>Demonstration criteria</label><textarea name="criteria" class="form-control" rows="2"></textarea></div>
                </div>
                <button class="btn btn-primary">Save skill</button>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Assign skills to classes and academic subjects</div>
        <div class="card-body">
            @foreach($classes as $class)
                <form method="post" action="{{ route('vocational.classes.skills.store', $class->id) }}" class="form-row align-items-end mb-3">@csrf
                    <div class="form-group col-md-3 mb-0"><label>{{ $class->section->name }} / {{ $class->name }}</label></div>
                    <div class="form-group col-md-3 mb-0"><select name="vocational_skill_id" class="form-control" required><option value="">Choose skill</option>@foreach($skills->where('status','Active') as $skill)<option value="{{ $skill->id }}">{{ $skill->name }}</option>@endforeach</select></div>
                    <div class="form-group col-md-3 mb-0"><select name="section_class_subject_id" class="form-control"><option value="">Dedicated assessment only</option>@foreach($class->sectionClassSubjects as $subject)<option value="{{ $subject->id }}">{{ $subject->name }}</option>@endforeach</select></div>
                    <div class="form-group col-md-2 mb-0"><button class="btn btn-outline-primary">Assign skill</button></div>
                </form>
            @endforeach
        </div>
    </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">Class skill assignments</div>
        <div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Section / class</th><th>Skill</th><th>Academic subject</th></tr></thead><tbody>
            @forelse($classSkills as $assignment)<tr><td>{{ $assignment->sectionClass->section->name }} / {{ $assignment->sectionClass->name }}</td><td>{{ $assignment->skill->name }}</td><td>{{ optional($assignment->sectionClassSubject)->name ?? 'Dedicated assessment' }}</td></tr>@empty<tr><td colspan="3" class="text-muted">No class skills assigned yet.</td></tr>@endforelse
        </tbody></table></div>
    </div>

    @if(Auth::user()->hasPermission('manage-subjects'))
    <div class="card mb-4">
        <div class="card-header">Dedicated vocational programmes</div>
        <div class="card-body">
            <form method="post" action="{{ route('vocational.programmes.store') }}" class="form-row align-items-end mb-4">@csrf
                <div class="form-group col-md-4"><label>Programme name</label><input name="name" class="form-control" required maxlength="150"></div>
                <div class="form-group col-md-6"><label>Description</label><input name="description" class="form-control"></div>
                <div class="form-group col-md-2"><button class="btn btn-primary">Add programme</button></div>
            </form>
            @foreach($programmes as $programme)
                <h5>{{ $programme->name }}</h5>
                <p class="text-muted">Classes: {{ $programme->classes->pluck('name')->join(', ') ?: 'None assigned' }}</p>
                <p class="text-muted">Instructors: {{ $programme->teachers->map(fn($teacher) => optional($teacher->user)->name)->filter()->join(', ') ?: 'None assigned' }}</p>
                @if(Auth::user()->hasPermission('manage-subjects'))
                <form method="post" action="{{ route('vocational.programmes.teachers.store', $programme->id) }}" class="form-row align-items-end mb-3">@csrf
                    <div class="form-group col-md-5 mb-0"><label>Assign instructor</label><select name="teacher_id" class="form-control" required><option value="">Choose teacher</option>@foreach($teachers as $teacher)<option value="{{ $teacher->id }}">{{ optional($teacher->user)->name ?? ('Teacher '.$teacher->id) }}</option>@endforeach</select></div>
                    <div class="form-group col-md-2 mb-0"><button class="btn btn-sm btn-outline-primary">Assign instructor</button></div>
                </form>
                @foreach($programme->classes as $programmeClass)
                    <form method="post" action="{{ route('vocational.programmes.class-skills.store', $programme->id) }}" class="form-row align-items-end mb-2">@csrf
                        <input type="hidden" name="section_class_id" value="{{ $programmeClass->id }}">
                        <div class="form-group col-md-3 mb-0"><label>{{ $programmeClass->name }} skill</label></div>
                        <div class="form-group col-md-5 mb-0"><select name="vocational_class_skill_id" class="form-control" required><option value="">Choose a skill assigned to this class</option>@foreach($classSkills->where('section_class_id',$programmeClass->id) as $assignment)<option value="{{ $assignment->id }}">{{ $assignment->skill->name }}</option>@endforeach</select></div>
                        <div class="form-group col-md-2 mb-0"><button class="btn btn-sm btn-outline-primary">Add programme skill</button></div>
                    </form>
                @endforeach
                @if($programme->classSkills->isNotEmpty())<p class="small text-muted">Programme skills: {{ $programme->classSkills->map(fn($link) => $link->sectionClass->name.' - '.(optional($link->classSkill->sectionClassSubject)->name ? $link->classSkill->sectionClassSubject->name.' / ' : '').$link->classSkill->skill->name)->join(', ') }}</p>@endif
                <form method="post" action="{{ route('vocational.programmes.classes.store', $programme->id) }}" class="form-row align-items-end mb-4">@csrf
                    <div class="form-group col-md-5"><label>Add programme class</label><select name="section_class_id" class="form-control" required><option value="">Choose a class</option>@foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->section->name }} / {{ $class->name }}</option>@endforeach</select></div>
                    <div class="form-group col-md-3"><label>Sequence (optional)</label><input type="number" min="1" name="sequence" class="form-control"></div>
                    <div class="form-group col-md-2"><button class="btn btn-outline-primary">Add class</button></div>
                </form>
                @endif
            @endforeach
        </div>
    </div>
    @endif

    @if(Auth::user()->hasAnyPermission('manage-students', 'manage-sections'))
    <div class="card mb-4">
        <div class="card-header">Dedicated programme enrolment and flexible placement</div>
        <div class="card-body">
            <form method="post" action="{{ route('vocational.enrolments.store') }}" class="form-row align-items-end">@csrf
                <div class="form-group col-md-3"><label>Student</label><select name="student_id" class="form-control" required><option value="">Choose student</option>@foreach($students as $student)<option value="{{ $student->id }}">{{ $student->name }}</option>@endforeach</select></div>
                <div class="form-group col-md-3"><label>Programme</label><select name="vocational_programme_id" class="form-control" required><option value="">Choose programme</option>@foreach($programmes as $programme)<option value="{{ $programme->id }}">{{ $programme->name }}</option>@endforeach</select></div>
                <div class="form-group col-md-3"><label>Placement class</label><select name="section_class_id" class="form-control" required><option value="">Choose class</option>@foreach($classes as $class)<option value="{{ $class->id }}">{{ $class->section->name }} / {{ $class->name }}</option>@endforeach</select></div>
                <div class="form-group col-md-3"><label>Placement basis</label><input name="placement_basis" class="form-control" placeholder="Prior record, placement assessment, etc." required maxlength="255"></div>
                <div class="form-group col-md-10"><label>Placement notes</label><input name="placement_notes" class="form-control"></div>
                <div class="form-group col-md-2"><button class="btn btn-primary">Enrol student</button></div>
            </form>
        </div>
    </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">Dedicated practical assessment</div>
        <div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Student</th><th>Programme / class</th><th>Assessment</th></tr></thead><tbody>
            @forelse($vocationalEnrolments as $vocationalEnrolment)
                <tr><td>{{ $vocationalEnrolment->student->name }}</td><td>{{ $vocationalEnrolment->programme->name }} / {{ $vocationalEnrolment->sectionClass->name }}</td><td>
                    @if(Auth::user()->hasAnyPermission('manage-assessments', 'manage-scores', 'manage-school-results'))
                    <form method="post" enctype="multipart/form-data" action="{{ route('vocational.assessments.store') }}" class="form-row align-items-end">@csrf
                        <input type="hidden" name="vocational_enrolment_id" value="{{ $vocationalEnrolment->id }}">
                        <div class="form-group col-md-3"><label>Skill</label><select name="vocational_skill_id" class="form-control" required><option value="">Choose skill</option>@foreach($vocationalEnrolment->programme->classSkills->where('section_class_id',$vocationalEnrolment->section_class_id) as $programmeSkill)<option value="{{ $programmeSkill->classSkill->skill->id }}">{{ $programmeSkill->classSkill->skill->name }}</option>@endforeach</select></div>
                        <div class="form-group col-md-2"><label>Outcome / mark</label><input name="outcome" class="form-control" required maxlength="50"></div>
                        <div class="form-group col-md-2"><label>Date</label><input type="date" name="assessed_at" value="{{ now()->toDateString() }}" class="form-control" required></div>
                        <div class="form-group col-md-3"><label>Observation / rubric (optional)</label><input name="observation" class="form-control"></div>
                        <div class="form-group col-md-2"><label>Evidence (optional)</label><input type="file" name="evidence" class="form-control-file"></div>
                        <div class="form-group col-md-6"><label>Rubric details (optional)</label><textarea name="rubric" class="form-control" rows="2"></textarea></div>
                        <div class="form-group col-md-4"><label>Notes (optional)</label><input name="notes" class="form-control"></div>
                        <div class="form-group col-12"><button class="btn btn-sm btn-outline-primary">Record practical assessment</button></div>
                    </form>
                    @endif
                    @foreach($vocationalEnrolment->assessments as $assessment)
                        <div class="small border-top py-1">{{ $assessment->assessed_at->format('Y-m-d') }} - {{ $assessment->skill->name }}: <strong>{{ $assessment->outcome }}</strong> @if($assessment->observation) | {{ $assessment->observation }} @endif @if($assessment->rubric) | Rubric: {{ $assessment->rubric }} @endif @if($assessment->evidence_path && Auth::user()->hasAnyPermission('manage-assessments', 'manage-scores', 'manage-school-results', 'view-student-results'))<a href="{{ route('vocational.assessments.evidence', $assessment->id) }}">Download evidence</a>@endif</div>
                    @endforeach
                </td></tr>
            @empty<tr><td colspan="3" class="text-muted">No active vocational programme enrolments.</td></tr>@endforelse
        </tbody></table></div>
    </div>

    @if(Auth::user()->hasAnyPermission('manage-students', 'manage-sections'))
    <div class="card">
        <div class="card-header">Register a student for one class skill</div>
        <div class="card-body">
            @foreach($classes as $class)
                @foreach($class->sectionClassStudents->where('status','Active') as $enrolment)
                    <form method="post" action="{{ route('vocational.student-choice.store', $enrolment->id) }}" class="form-row align-items-center mb-2">@csrf
                        <div class="col-md-4">{{ $enrolment->student->name }} - {{ $class->name }}</div>
                        <div class="col-md-4"><select name="vocational_class_skill_id" class="form-control" required><option value="">Choose a skill</option>@foreach($classSkills->where('section_class_id',$class->id)->whereNotNull('section_class_subject_id') as $assignment)<option value="{{ $assignment->id }}" @selected(optional($enrolment->vocationalSkillChoice)->vocational_class_skill_id == $assignment->id)>{{ $assignment->skill->name }}</option>@endforeach</select></div>
                        <div class="col-md-2"><button class="btn btn-sm btn-outline-primary">Save choice</button></div>
                    </form>
                @endforeach
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
