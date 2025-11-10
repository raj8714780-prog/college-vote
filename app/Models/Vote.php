<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
     public $timestamps = false;
    protected $fillable = ['election_id','candidate_id','student_id','cast_at'];
    protected $casts = ['cast_at'=>'datetime'];
}
