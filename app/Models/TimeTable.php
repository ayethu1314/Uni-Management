<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeTable extends Model
{
    use HasFactory;
    use HasFactory;
     public function department(){
        return $this->belongsTo(Department::class,'department_id');
    }
    public function academic(){
        return $this->belongsTo(Academic::class,'academic_id');
    }
}
