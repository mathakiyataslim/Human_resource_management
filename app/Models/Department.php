<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = "departments";
    protected $fillable = [
        'name',
        'status'
    ];

    public function designations(){
        return $this->hasMany(Designation::class, 'department_id', 'id');
    }
}
