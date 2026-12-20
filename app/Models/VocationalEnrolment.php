<?php

namespace App\Models;

class VocationalEnrolment extends BaseModel
{
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function programme()
    {
        return $this->belongsTo(VocationalProgramme::class, 'vocational_programme_id');
    }

    public function sectionClass()
    {
        return $this->belongsTo(SectionClass::class);
    }

    public function assessments()
    {
        return $this->hasMany(VocationalSkillAssessment::class);
    }
}
