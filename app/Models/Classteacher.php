<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classteacher extends Model
{
    use HasFactory;
    protected $table = "classteach_user";
    protected $fillable = [
    'techears',
    'user_id',
    'ClassId',

];
}
