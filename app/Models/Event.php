<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    protected $appends = ['event_image'];
 
public function getEventImageAttribute()
{
    if (!$this->attributes['event_image']) {
        return null;
    }
 
    return asset('storage/events/' . $this->attributes['event_image']);
}
 
    protected $casts = [
        'date' => 'datetime',  // string ကို Carbon object လိုပြောင်းပေး
    ];
     public function department(){
        return $this->belongsTo(Department::class,'department_id');
    }
    public function academic(){
        return $this->belongsTo(Academic::class,'academic_id');
    }
}
