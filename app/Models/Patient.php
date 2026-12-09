<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'nik',
        'name',
        'age',
        'gender',
        'blood_type',
        'phone',
        'address',
        'guarantor',
        'drug_allergy',
        'emergency_contact',
        'medical_record_number',
    ];
}