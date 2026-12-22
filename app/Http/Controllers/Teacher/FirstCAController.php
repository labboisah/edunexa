<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubjectTeacherTermlyUpload;
use App\Models\StudentResult;

class FirstCAController extends Controller
{
    use EnsuresTeacherAssignment;

    public function index($uploadId) {
        $this->assertAssignedUpload((int) $uploadId);
        return view('teacher.subject.firstca.index',['upload'=>SubjectTeacherTermlyUpload::find($uploadId)]);
    }

    public function store(Request $request) {
        $scores = $request->input('scores', []);
        abort_unless(is_array($scores) && count($scores) > 0, 422);
        $this->assertAssignedResults($scores);

        foreach($scores as $studentResultId => $firstCAScore){
            $result = StudentResult::findOrFail($studentResultId);
            $result->update(['first_ca'=>$firstCAScore]);
            $result->first_ca = $firstCAScore;
            $result->save();

            $result->updateTotalAndComputeGrade();
        }


        return redirect()->route('teacher.subject.firstca.index',[$result->subjectTeacherTermlyUpload->id])->withSuccess('First CA Score Uploaded');
    }
}
