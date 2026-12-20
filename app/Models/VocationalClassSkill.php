<?php

namespace App\Models;

class VocationalClassSkill extends BaseModel
{
    protected $table = 'vocational_class_skills';

    public function sectionClass()
    {
        return $this->belongsTo(SectionClass::class);
    }

    public function skill()
    {
        return $this->belongsTo(VocationalSkill::class, 'vocational_skill_id');
    }

    public function sectionClassSubject()
    {
        return $this->belongsTo(SectionClassSubject::class);
    }

    public function studentChoices()
    {
        return $this->hasMany(SectionClassStudentVocationalSkill::class);
    }
}
