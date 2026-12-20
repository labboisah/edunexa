<?php

namespace App\Models;

class VocationalProgramme extends BaseModel
{
    public function classes()
    {
        return $this->belongsToMany(SectionClass::class, 'vocational_programme_classes')
            ->withPivot('sequence')->withTimestamps()->orderByPivot('sequence');
    }

    public function enrolments()
    {
        return $this->hasMany(VocationalEnrolment::class);
    }

    public function classSkills()
    {
        return $this->hasMany(VocationalProgrammeClassSkill::class);
    }

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'vocational_programme_teachers')->withTimestamps();
    }
}
