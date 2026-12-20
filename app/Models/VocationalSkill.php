<?php

namespace App\Models;

class VocationalSkill extends BaseModel
{
    public function classAssignments()
    {
        return $this->hasMany(VocationalClassSkill::class);
    }

    public function assessments()
    {
        return $this->hasMany(VocationalSkillAssessment::class);
    }
}
