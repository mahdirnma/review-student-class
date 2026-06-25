<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable=[
        'firstName',
        'lastName',
        'age',
        'gender',
        'classroom_id',
        'is_active',
    ];
    public function classroom(){
        return $this->belongsTo(Classroom::class);
    }
}
