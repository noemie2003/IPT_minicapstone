<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Volunteer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_opportunity_id',
        'status',
        'image',
        'hours_contributed',
        'notes',
    ];

    protected $casts = [
        'hours_contributed' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function serviceOpportunity()
    {
        return $this->belongsTo(ServiceOpportunity::class);
    }
}
