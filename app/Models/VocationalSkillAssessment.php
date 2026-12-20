<?php

namespace App\Models;

class VocationalSkillAssessment extends BaseModel
{
    protected $dates = ['assessed_at'];

    public function skill()
    {
        return $this->belongsTo(VocationalSkill::class, 'vocational_skill_id');
    }

    public function academicEnrolment()
    {
        return $this->belongsTo(SectionClassStudent::class, 'section_class_student_id');
    }

    public function vocationalEnrolment()
    {
        return $this->belongsTo(VocationalEnrolment::class);
    }

    public function assessor()
    {
        return $this->belongsTo(User::class, 'assessed_by');
    }
}
