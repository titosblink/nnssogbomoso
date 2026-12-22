<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subjectteacher extends Model
{
     use HasFactory;
    protected $table = "subj_user";
    protected $fillable = [
    'techears',
    'user_id',
    'subjectsId',
    'class_id',

];


}

