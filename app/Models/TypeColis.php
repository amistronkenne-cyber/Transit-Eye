<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeColis extends Model
{
    protected $table = 'type_colis'; // Nom exact dans ton MCD
    protected $primaryKey = 'id_type';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['id_type', 'libelle_type'];
}
