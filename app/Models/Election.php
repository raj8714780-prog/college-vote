<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
     protected $fillable = ['title','starts_at','ends_at','status'];
    protected $casts = ['starts_at'=>'datetime','ends_at'=>'datetime'];
    public function candidates(){ return $this->hasMany(Candidate::class); }
}
