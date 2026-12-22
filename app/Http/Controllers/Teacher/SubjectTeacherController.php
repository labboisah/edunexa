<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SectionClassSubjectTeacher;

class SubjectTeacherController extends Controller
{
    use EnsuresTeacherAssignment;

    function index($sectionClassSubjectTeacherId) {
        $this->assertAssignedSubjectTeacher((int) $sectionClassSubjectTeacherId);
        return view('teacher.subject.index', ['sectionClassSubjectTeacher' => SectionClassSubjectTeacher::find($sectionClassSubjectTeacherId)]);
    }
}
