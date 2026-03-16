<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TypeColisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        \App\Models\TypeColis::create(['id_type' => 'T01', 'libelle_type' => 'Courrier']);
        \App\Models\TypeColis::create(['id_type' => 'T02', 'libelle_type' => 'Matériel Fragile']);
        \App\Models\TypeColis::create(['id_type' => 'T03', 'libelle_type' => 'Colis Lourd']);
    }
}
