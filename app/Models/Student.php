<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Student extends Model
{
    use HasFactory;

    protected $fillable=['admin_id',
      'first_name',
                          'last_name',
                          'birth_date',
                           'guardian_name',
                          'phone',
                          'status',
                          'belt',
                          'image',
                          'age'
                            ];

  protected $casts=[
    'birth_date'=>'datetime:Y-m-d',
  ];                         


  public function payments(){
    return $this->hasMany(Payment::class);
  }

  public function admin() {
    return $this->belongsTo(User::class, 'admin_id');
}

public function getAgeAttribute()
    {
        return $this->birth_date 
            ? Carbon::parse($this->birth_date)->age 
            : null;
    }
}
