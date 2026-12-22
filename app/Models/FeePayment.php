<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FeePayment extends Model
{
    protected $table    = 'fee_payments';
    protected $fillable = ['student_id','class_name','session','term','amount','payment_method','reference','notes','recorded_by'];
}
