<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Doctor extends Model { protected $fillable=['department_id','name','specialty']; public function department(){return $this->belongsTo(Department::class);} public function visits(){return $this->hasMany(Visit::class);} }
