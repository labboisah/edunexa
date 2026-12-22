<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubjectTeacherTermlyUpload;
use App\Models\StudentResult;

class SecondCAController extends Controller
{
    use EnsuresTeacherAssignment;

    public function index($uploadId) {
        $this->assertAssignedUpload((int) $uploadId);
        return view('teacher.subject.secondca.index',['upload'=>SubjectTeacherTermlyUpload::find($uploadId)]);
    }

    public function store(Request $request) {
        $scores = $request->input('scores', []);
        abort_unless(is_array($scores) && count($scores) > 0, 422);
        $this->assertAssignedResults($scores);

        foreach($scores as $studentResultId => $secondCAScore){
            $result = StudentResult::findOrFail($studentResultId);
            $result->second_ca = $secondCAScore;
            $result->save();

            $result->updateTotalAndComputeGrade();
        }


        return redirect()->route('teacher.subject.secondca.index',[$result->subjectTeacherTermlyUpload->id])->withSuccess('Second CA Score Uploaded');
    }
}
