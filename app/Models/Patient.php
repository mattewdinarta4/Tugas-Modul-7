<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Patient extends Model { protected $fillable=['medical_record_number','nik','name','age','gender','blood_type','phone','address','guarantor','drug_allergy','emergency_contact']; public function visits(){return $this->hasMany(Visit::class);} }
