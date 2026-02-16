<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    //Autoriser l'enregistrement de ces champs
    protected $fillable = ['name','city','address'];
}
