<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PromotionHistory extends Model
{
    protected $table      = 'promotion_history';
    public    $timestamps = false;
    protected $fillable   = ['from_class','to_class','student_count','session','promoted_by','created_at'];
}
