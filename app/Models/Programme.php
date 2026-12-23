<?php

namespace App\Models;

class Programme extends BaseModel
{
    protected $table = 'learning_programmes';

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }
}
