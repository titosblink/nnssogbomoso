<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classuser extends Model
{
    use HasFactory;
    protected $table = "class_user";
    protected $fillable = [
    'subject',
    'class_id',
    'user_id',

];


    public function subject()
    {
        return $this->belongsTo(Subjects::class, 'subjectsId');
    }

    // We link to class_user to find the class assigned to this teacher/subject
    public function classAssignment()
    {
        return $this->hasOne(ClassUser::class, 'user_id', 'user_id');
    }
}
