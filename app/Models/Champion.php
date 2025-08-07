<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Champion extends Model
{
    protected $fillable = ['champion_id', 'name'];
    
    // Optional: if you want to disable auto-increment ID and use champion_id as PK
    // protected $primaryKey = 'champion_id';
    // public $incrementing = false;
    // protected $keyType = 'int';
}
