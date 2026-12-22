<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubjectTeacherTermlyUpload;
use App\Models\StudentResult;

class ExamController extends Controller
{
    use EnsuresTeacherAssignment;

    public function index($uploadId) {
        $this->assertAssignedUpload((int) $uploadId);
        return view('teacher.subject.exam.index',['upload'=>SubjectTeacherTermlyUpload::find($uploadId)]);
    }

    public function submit($uploadId) {
        $this->assertAssignedUpload((int) $uploadId);
        $upload = SubjectTeacherTermlyUpload::find($uploadId);
        $upload->update(['status'=>1]);
        return redirect()->route('teacher.subject.exam.index',[$upload->id])->withSuccess('Result Submitted to Class Master Successfully');
    }


    public function store(Request $request) {
        $scores = $request->input('scores', []);
        abort_unless(is_array($scores) && count($scores) > 0, 422);
        $this->assertAssignedResults($scores);

        foreach($scores as $studentResultId => $examScore){
            $result = StudentResult::findOrFail($studentResultId);
            $result->exam = $examScore;
            $result->save();
            $result->updateTotalAndComputeGrade();
        }

        return redirect()->route('teacher.subject.exam.index',[$result->subjectTeacherTermlyUpload->id])->withSuccess('Exam Score Uploaded');
    }
}
