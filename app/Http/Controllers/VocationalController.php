<?php

namespace App\Http\Controllers;

use App\Models\SectionClass;
use App\Models\SectionClassStudent;
use App\Models\SectionClassSubject;
use App\Models\SectionClassStudentVocationalSkill;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\VocationalClassSkill;
use App\Models\VocationalEnrolment;
use App\Models\VocationalProgramme;
use App\Models\VocationalProgrammeClassSkill;
use App\Models\VocationalSkill;
use App\Models\VocationalSkillAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class VocationalController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->hasAnyPermission('manage-subjects', 'manage-sections', 'manage-assessments', 'manage-scores', 'manage-school-results'), 403);
        $user = Auth::user();
        $isManager = $user->hasAnyPermission('manage-subjects', 'manage-sections', 'manage-students', 'manage-school-results');
        $programmes = VocationalProgramme::with(['classes', 'teachers', 'classSkills.classSkill.skill'])->orderBy('name');
        $enrolments = VocationalEnrolment::with(['student', 'programme.classSkills.classSkill.skill', 'sectionClass', 'assessments.skill'])
            ->where('status', 'Active');
        if (!$isManager) {
            $teacherId = optional($user->teacher)->id;
            if (!$teacherId) {
                $enrolments->whereRaw('1 = 0');
                $programmes->whereRaw('1 = 0');
            } else {
                $programmes->whereHas('teachers', fn ($query) => $query->where('teachers.id', $teacherId));
                $enrolments->whereHas('programme.teachers', fn ($query) => $query->where('teachers.id', $teacherId));
            }
        }

        return view('vocational.index', [
            'skills' => VocationalSkill::orderBy('name')->get(),
            'classes' => SectionClass::with('section')->orderBy('name')->get(),
            'classSkills' => VocationalClassSkill::with(['sectionClass.section', 'skill', 'sectionClassSubject'])
                ->orderBy('section_class_id')->get(),
            'students' => Student::orderBy('name')->get(),
            'programmes' => $programmes->get(),
            'vocationalEnrolments' => $enrolments->latest()->get(),
            'teachers' => Teacher::with('user')->orderBy('id')->get(),
        ]);
    }

    public function storeProgramme(Request $request)
    {
        abort_unless(Auth::user()->hasPermission('manage-subjects'), 403);
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:vocational_programmes,name',
            'description' => 'nullable|string|max:5000',
        ]);
        VocationalProgramme::create($data);

        return back()->with('success', 'Vocational programme added.');
    }

    public function assignProgrammeClass(Request $request, $programmeId)
    {
        abort_unless(Auth::user()->hasPermission('manage-subjects'), 403);
        $data = $request->validate([
            'section_class_id' => 'required|exists:section_classes,id',
            'sequence' => 'nullable|integer|min:1',
        ]);
        VocationalProgramme::findOrFail($programmeId)->classes()->syncWithoutDetaching([
            $data['section_class_id'] => ['sequence' => $data['sequence'] ?? null],
        ]);

        return back()->with('success', 'Programme class added.');
    }

    public function assignProgrammeClassSkill(Request $request, $programmeId)
    {
        abort_unless(Auth::user()->hasPermission('manage-subjects'), 403);
        $data = $request->validate([
            'section_class_id' => 'required|exists:section_classes,id',
            'vocational_class_skill_id' => 'required|exists:vocational_class_skills,id',
        ]);
        $programme = VocationalProgramme::findOrFail($programmeId);
        abort_unless($programme->classes()->whereKey($data['section_class_id'])->exists(), 422);
        abort_unless(VocationalClassSkill::whereKey($data['vocational_class_skill_id'])
            ->where('section_class_id', $data['section_class_id'])->exists(), 422);

        VocationalProgrammeClassSkill::firstOrCreate([
            'vocational_programme_id' => $programme->id,
            'section_class_id' => $data['section_class_id'],
            'vocational_class_skill_id' => $data['vocational_class_skill_id'],
        ]);

        return back()->with('success', 'Skill added to programme class.');
    }

    public function assignProgrammeTeacher(Request $request, $programmeId)
    {
        abort_unless(Auth::user()->hasPermission('manage-subjects'), 403);
        $data = $request->validate(['teacher_id' => 'required|exists:teachers,id']);
        VocationalProgramme::findOrFail($programmeId)->teachers()->syncWithoutDetaching([$data['teacher_id']]);

        return back()->with('success', 'Programme instructor assigned.');
    }

    public function enrolStudent(Request $request)
    {
        abort_unless(Auth::user()->hasAnyPermission('manage-students', 'manage-sections'), 403);
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'vocational_programme_id' => 'required|exists:vocational_programmes,id',
            'section_class_id' => 'required|exists:section_classes,id',
            'placement_basis' => 'required|string|max:255',
            'placement_notes' => 'nullable|string|max:5000',
        ]);
        abort_unless(VocationalProgramme::findOrFail($data['vocational_programme_id'])
            ->classes()->whereKey($data['section_class_id'])->exists(), 422);

        VocationalEnrolment::create($data + [
            'academic_session_id' => optional(\App\Models\AcademicSession::where('status', 'Active')->first())->id,
            'placed_by' => Auth::id(),
        ]);

        return back()->with('success', 'Student enrolled in vocational programme.');
    }

    public function assessSkill(Request $request)
    {
        abort_unless(Auth::user()->hasAnyPermission('manage-assessments', 'manage-scores', 'manage-school-results'), 403);
        $data = $request->validate([
            'vocational_enrolment_id' => 'required|exists:vocational_enrolments,id',
            'vocational_skill_id' => 'required|exists:vocational_skills,id',
            'assessed_at' => 'required|date',
            'outcome' => 'required|string|max:50',
            'rubric' => 'nullable|string|max:10000',
            'observation' => 'nullable|string|max:10000',
            'evidence' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
            'notes' => 'nullable|string|max:5000',
        ]);
        $enrolment = VocationalEnrolment::findOrFail($data['vocational_enrolment_id']);
        abort_unless($enrolment->status === 'Active', 422);
        if (!$this->canManageVocationalPrograms()) {
            abort_unless($enrolment->programme->teachers()->where('teachers.id', optional(Auth::user()->teacher)->id)->exists(), 403);
        }
        $classSkill = VocationalClassSkill::where('section_class_id', $enrolment->section_class_id)
            ->where('vocational_skill_id', $data['vocational_skill_id'])->firstOrFail();
        abort_unless(VocationalProgrammeClassSkill::where('vocational_programme_id', $enrolment->vocational_programme_id)
            ->where('section_class_id', $enrolment->section_class_id)
            ->where('vocational_class_skill_id', $classSkill->id)->exists(), 422);
        $evidencePath = $request->file('evidence')
            ? $request->file('evidence')->store('vocational-evidence') : null;
        unset($data['evidence']);
        $data['evidence_path'] = $evidencePath;
        $data['assessed_by'] = Auth::id();
        VocationalSkillAssessment::create($data);

        return back()->with('success', 'Practical skill assessment recorded.');
    }

    public function downloadEvidence($assessmentId)
    {
        abort_unless(Auth::user()->hasAnyPermission('manage-assessments', 'manage-scores', 'manage-school-results', 'view-student-results'), 403);
        $assessment = VocationalSkillAssessment::findOrFail($assessmentId);
        if (!Auth::user()->hasAnyPermission('manage-school-results', 'manage-subjects', 'manage-sections', 'manage-students')) {
            abort_unless($assessment->vocationalEnrolment && $assessment->vocationalEnrolment->programme->teachers()
                ->where('teachers.id', optional(Auth::user()->teacher)->id)->exists(), 403);
        }
        abort_unless($assessment->evidence_path && Storage::disk('local')->exists($assessment->evidence_path), 404);

        return Storage::disk('local')->download($assessment->evidence_path);
    }

    public function storeSkill(Request $request)
    {
        abort_unless(Auth::user()->hasPermission('manage-subjects'), 403);
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:vocational_skills,name',
            'description' => 'nullable|string|max:5000',
            'criteria' => 'nullable|string|max:10000',
        ]);
        VocationalSkill::create($data);

        return back()->with('success', 'Vocational skill added.');
    }

    public function assignSkill(Request $request, $classId)
    {
        abort_unless(Auth::user()->hasPermission('manage-subjects'), 403);
        $class = SectionClass::findOrFail($classId);
        $data = $request->validate([
            'vocational_skill_id' => ['required', Rule::exists('vocational_skills', 'id')->where('status', 'Active')],
            'section_class_subject_id' => 'nullable|exists:section_class_subjects,id',
        ]);
        if (!empty($data['section_class_subject_id'])) {
            abort_unless(SectionClassSubject::whereKey($data['section_class_subject_id'])
                ->where('section_class_id', $class->id)->exists(), 422);
        }

        $assignment = VocationalClassSkill::firstOrNew([
            'section_class_id' => $class->id,
            'vocational_skill_id' => $data['vocational_skill_id'],
        ]);
        if (!empty($data['section_class_subject_id'])) {
            $assignment->section_class_subject_id = $data['section_class_subject_id'];
        }
        $assignment->save();

        return back()->with('success', 'Skill assigned to class.');
    }

    public function chooseSkill(Request $request, $enrolmentId)
    {
        abort_unless(Auth::user()->hasAnyPermission('manage-students', 'manage-sections'), 403);
        $enrolment = SectionClassStudent::findOrFail($enrolmentId);
        abort_unless($enrolment->status === 'Active', 422);
        $data = $request->validate(['vocational_class_skill_id' => 'required|exists:vocational_class_skills,id']);
        $classSkill = VocationalClassSkill::findOrFail($data['vocational_class_skill_id']);
        abort_unless($classSkill->section_class_id == $enrolment->section_class_id
            && $classSkill->section_class_subject_id, 422);

        SectionClassStudentVocationalSkill::updateOrCreate(
            ['section_class_student_id' => $enrolment->id],
            ['vocational_class_skill_id' => $classSkill->id, 'registered_by' => Auth::id()]
        );

        return back()->with('success', 'Student vocational skill registration saved.');
    }

    private function canManageVocationalPrograms()
    {
        return Auth::user()->hasAnyPermission('manage-school-results', 'manage-subjects', 'manage-sections', 'manage-students');
    }
}
