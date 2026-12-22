<?php

namespace App\Http\Controllers\Teacher;

use App\Models\SectionClass;
use App\Models\SectionClassStudentTerm;
use App\Models\SectionClassStudentTermAccessment;
use App\Models\SectionClassSubjectTeacher;
use App\Models\SectionClassTeacher;
use App\Models\Student;
use App\Models\StudentResult;
use App\Models\SubjectTeacherTermlyUpload;

trait EnsuresTeacherAssignment
{
    private function assignedTeacherId(): ?int
    {
        $user = auth()->user();
        abort_unless($user, 403);

        if ($user->isSuperAdmin() || $user->hasPermission('manage-teachers')) {
            return null;
        }

        abort_unless($user->teacher, 403, 'A teacher profile is required for assigned-class access.');

        return (int) $user->teacher->id;
    }

    private function assertAssignedClass(int $sectionClassId): void
    {
        $teacherId = $this->assignedTeacherId();
        if ($teacherId !== null) {
            abort_unless(SectionClass::whereKey($sectionClassId)->whereHas('sectionClassTeachers', fn ($query) => $query->where('teacher_id', $teacherId))->exists(), 403);
        }
    }

    private function assertAssignedClassTeacher(int $classTeacherId): void
    {
        $teacherId = $this->assignedTeacherId();
        if ($teacherId !== null) {
            abort_unless(SectionClassTeacher::whereKey($classTeacherId)->where('teacher_id', $teacherId)->exists(), 403);
        }
    }

    private function assertAssignedSubjectTeacher(int $subjectTeacherId): void
    {
        $teacherId = $this->assignedTeacherId();
        if ($teacherId !== null) {
            abort_unless(SectionClassSubjectTeacher::whereKey($subjectTeacherId)->where('teacher_id', $teacherId)->exists(), 403);
        }
    }

    private function assertAssignedUpload(int $uploadId): void
    {
        $teacherId = $this->assignedTeacherId();
        if ($teacherId !== null) {
            abort_unless(SubjectTeacherTermlyUpload::whereKey($uploadId)->whereHas('sectionClassSubjectTeacher', fn ($query) => $query->where('teacher_id', $teacherId))->exists(), 403);
        }
    }

    private function assertAssignedStudent(int $studentId): void
    {
        $teacherId = $this->assignedTeacherId();
        if ($teacherId !== null) {
            abort_unless(Student::whereKey($studentId)->whereHas('sectionClassStudents.sectionClass.sectionClassTeachers', fn ($query) => $query->where('teacher_id', $teacherId))->exists(), 403);
        }
    }

    private function assertAssignedStudentTerm(int $studentTermId): void
    {
        $teacherId = $this->assignedTeacherId();
        if ($teacherId !== null) {
            abort_unless(SectionClassStudentTerm::whereKey($studentTermId)->whereHas('sectionClassStudent.sectionClass.sectionClassTeachers', fn ($query) => $query->where('teacher_id', $teacherId))->exists(), 403);
        }
    }

    private function assertAssignedAssessment(int $assessmentId): void
    {
        $teacherId = $this->assignedTeacherId();
        if ($teacherId !== null) {
            abort_unless(SectionClassStudentTermAccessment::whereKey($assessmentId)->whereHas('sectionClassStudentTerm.sectionClassStudent.sectionClass.sectionClassTeachers', fn ($query) => $query->where('teacher_id', $teacherId))->exists(), 403);
        }
    }

    private function assertAssignedResult(int $resultId): void
    {
        $teacherId = $this->assignedTeacherId();
        if ($teacherId !== null) {
            abort_unless(StudentResult::whereKey($resultId)->whereHas('subjectTeacherTermlyUpload.sectionClassSubjectTeacher', fn ($query) => $query->where('teacher_id', $teacherId))->exists(), 403);
        }
    }

    private function assertAssignedResults(array $resultIds): void
    {
        $teacherId = $this->assignedTeacherId();
        if ($teacherId !== null) {
            $ids = array_map('intval', array_keys($resultIds));
            abort_unless(count($ids) === StudentResult::whereIn('id', $ids)->whereHas('subjectTeacherTermlyUpload.sectionClassSubjectTeacher', fn ($query) => $query->where('teacher_id', $teacherId))->count(), 403);
        }
    }
}
