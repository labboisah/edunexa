<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guardian;
use App\Models\SectionClassStudentTerm;

class ResultSearchController extends Controller
{
    public function check($error = null) {
        return view('auth.result.check', compact('error'));
    }

    public function search(Request $request) {
        $request->validate(['access_code'=>'required']);
        $studentTerm = SectionClassStudentTerm::where('access_code',strtoupper($request->access_code))->first();
        
        $error = null;
        // check if the result is published
       

        if(!$studentTerm){
            $error = 'Invalid Access Code';
        }else if($studentTerm->sectionClassStudentTermResultPublish && $studentTerm->sectionClassStudentTermResultPublish->position){
            
            if(count($studentTerm->studentResults) == 0){
                $error = 'No subject results found';
            }

        }else{
            $error = 'Result is under processing';
        }
        
        if(!$error){

            session(['result_access_student_term_id' => $studentTerm->id]);

            if(optional($studentTerm->sectionClassStudent->student->guardian)->status === 'pending'){
                return redirect()->route('result.guardian',[$studentTerm->id]);
            }else{
                return redirect()->route('result.view',[$studentTerm->id]);
            }
        }
        // set error message and redirect back to check page

        return redirect()->route('result.check')->with('error', $error);

    }

    public function guardian($studentTermId) {
        $studentTerm = $this->authorizedStudentTerm($studentTermId);
        abort_unless($studentTerm->sectionClassStudent->student->guardian->status === 'pending', 403);
        return view('auth.result.guardian',['studentTerm'=>$studentTerm]);
    }

    public function view($studentTermId) {
        $studentTerm = $this->authorizedStudentTerm($studentTermId);
        return view('auth.result.view',['studentTerm'=>$studentTerm]);
    }

    public function updateGuardian(Request $request, $guardianId, $studentTermId) {
        $request->validate([
            'name'=>'required',
            'phone'=>'required',
            'address'=>'required',
        ]);
        $studentTerm = $this->authorizedStudentTerm($studentTermId);
        abort_unless((int) $studentTerm->sectionClassStudent->student->guardian_id === (int) $guardianId, 403);
        $guardian = Guardian::findOrFail($guardianId);
        $guardian->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'address'=>$request->address,
            'status'=>'updated',
        ]);

        return redirect()->route('result.view',[$studentTermId]);
    }

    private function authorizedStudentTerm($studentTermId)
    {
        abort_unless((string) session('result_access_student_term_id') === (string) $studentTermId, 403);
        return SectionClassStudentTerm::findOrFail($studentTermId);
    }
}
