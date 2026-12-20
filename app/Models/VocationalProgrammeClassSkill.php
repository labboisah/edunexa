<?php

namespace App\Models;

class VocationalProgrammeClassSkill extends BaseModel
{
    protected $table = 'vocational_programme_class_skills';

    public function programme()
    {
        return $this->belongsTo(VocationalProgramme::class, 'vocational_programme_id');
    }

    public function sectionClass()
    {
        return $this->belongsTo(SectionClass::class);
    }

    public function classSkill()
    {
        return $this->belongsTo(VocationalClassSkill::class, 'vocational_class_skill_id');
    }
}
