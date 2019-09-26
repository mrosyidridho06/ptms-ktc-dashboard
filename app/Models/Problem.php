<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Problem extends Model
{
   protected $fillable = [
       'name',
       'is_working_delay'
   ];

   public function getNameAttribute($value)
   {
       return $this->is_working_delay ? "WORKING DELAY: " . $value : $value;
   }
}
