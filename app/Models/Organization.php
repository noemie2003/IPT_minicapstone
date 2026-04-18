<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'contact_email',
        'contact_phone',
        'logo',
    ];

    public function serviceOpportunities()
    {
        return $this->hasMany(ServiceOpportunity::class);
    }

    public function volunteers()
    {
        return $this->hasManyThrough(Volunteer::class, ServiceOpportunity::class);
    }
}
