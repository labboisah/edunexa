<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentResult;
use App\Models\SubjectTeacherTermlyUpload;

class AssignmentController extends Controller
{
    use EnsuresTeacherAssignment;

    public function index($uploadId) {
        $this->assertAssignedUpload((int) $uploadId);
        return view('teacher.subject.assignment.index',['upload'=>SubjectTeacherTermlyUpload::find($uploadId)]);
    }

    public function store(Request $request) {
        $scores = $request->input('scores', []);
        abort_unless(is_array($scores) && count($scores) > 0, 422);
        $this->assertAssignedResults($scores);

        foreach($scores as $studentResultId => $assignmentScore){
            $result = StudentResult::findOrFail($studentResultId);
            $result->update(['assignment'=>$assignmentScore]);

            $result->updateTotalAndComputeGrade();
        }


        return redirect()->route('teacher.subject.assignment.index',[$result->subjectTeacherTermlyUpload->id])->withSuccess('Assignment Uploaded');
    }
}
