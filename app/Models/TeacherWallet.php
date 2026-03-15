<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherWallet extends Model
{
    protected $fillable = [
        'teacher_id',
        'school_id',
        'teacher_coins',
        'ledger_status',
        'payment_date',
        'shift',
        'status',
    ];
}
