<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = ['admin_id',
        'student_id',
        'amount',
        'payment_date',
        'month',
        'assurance',
    ];

    public function student(){
        return $this->belongsTo(Student::class);
    }

    public function admin() {
    return $this->belongsTo(User::class,'admin_id');
}

}
