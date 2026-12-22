<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table    = 'attendance';
    protected $fillable = ['student_id','class_name','date','status','session','term','marked_by'];
}
