<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;
    protected $appends = ['file'];
 
public function getFileAttribute()//get so tr laravel mhr accessor loh call tl model nae relation shi tae database htae ka column twy ko modify lote chin tae akha use tl br mhr lote sa yr ma lo pl modify lote chin tae akha accessor call p lote tl
//php mhr magic method ko search kyi
{
    if (!$this->attributes['file']) {
        return null;
    }
 
    return asset('storage/' . $this->attributes['file']);
}
     public function department(){
        return $this->belongsTo(Department::class,'department_id');
    }
    public function academic(){
        return $this->belongsTo(Academic::class,'academic_id');
    }
}
