<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $table = "designations";
    protected $fillable = [
        'name',
        'department_id',
        'status'
    ];

    public function department(){
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function employees(){
        return $this->hasMany(Employee::class, 'designation_id');
    }
}
