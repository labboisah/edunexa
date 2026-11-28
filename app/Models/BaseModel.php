<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class BaseModel extends Model
{
    protected $guarded = [];

    public function currentSession()
    {
        return AcademicSession::where('status','Active')->first();
    }

    public function generateQRCode($data, $size = 250)
    {
        $renderer = new ImageRenderer(new RendererStyle($size), new SvgImageBackEnd());

        return (new Writer($renderer))->writeString($data);
    }

    public function currentSessionTerm()
    {
        return $this->currentSession()->academicSessionTerms->where('status','Active')->first();
    }

    public function nextSession()
    {
        $session = AcademicSession::find($this->currentSession()->id + 1);
        if(!$session){
            $oldSessionName = $this->currentSession()->name;
            $start = substr($oldSessionName,0,4)+1;
            $end = substr($oldSessionName,5,4)+1;
            $session = AcademicSession::firstOrCreate(['name'=>$start.'/'.$end]);
            foreach([1,2,3] as $termId){
                $session->academicSessionTerms()->firstOrCreate(['term_id'=>$termId]);
            }
        }
        return $session;
    }

    public function admissionLetter()
    {
        return AdmissionLetter::firstOrCreate([]);
    }

}
