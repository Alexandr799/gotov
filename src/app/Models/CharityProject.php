<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CharityProject extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'status',
        'start_date',
        'full_description',
        'total_donations',
        'sort_order',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'total_donations' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
