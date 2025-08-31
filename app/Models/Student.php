<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable=['first_name',
                          'last_name',
                          'birth_date',
                           'guardian_name',
                          'phone',
                          'status',
                          'belt',
                          'image'
                            ];

  protected $casts=[
    'birth_date'=>'datetime:Y-m-d',
  ];                         


  public function payments(){
    return $this->hasMany(Payment::class);
  }
}
