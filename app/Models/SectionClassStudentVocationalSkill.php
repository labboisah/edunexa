<?php

namespace App\Models;

class SectionClassStudentVocationalSkill extends BaseModel
{
    public function enrolment()
    {
        return $this->belongsTo(SectionClassStudent::class, 'section_class_student_id');
    }

    public function classSkill()
    {
        return $this->belongsTo(VocationalClassSkill::class, 'vocational_class_skill_id');
    }
}
