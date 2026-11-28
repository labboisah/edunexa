<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommercialFeature extends Model
{
    use HasFactory;

    protected $table = 'commercial_module_features';

    protected $fillable = [
        'commercial_module_id',
        'name',
        'description',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function module()
    {
        return $this->belongsTo(CommercialModule::class, 'commercial_module_id');
    }
}
