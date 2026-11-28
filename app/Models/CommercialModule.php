<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommercialModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
        'monthly_price',
        'setup_fee',
        'sort_order',
    ];

    protected $casts = [
        'monthly_price' => 'decimal:2',
        'setup_fee' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function features()
    {
        return $this->hasMany(CommercialFeature::class, 'commercial_module_id');
    }
}
