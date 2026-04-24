<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        DB::table('users')->insert([
            
        'name' => 'Administrador',
        'email' => 'admin',
        'password' => Hash::make('123'),

        ]);

        DB::table('users')->insert([

        'name' => 'Professor',
        'email' => 'prof',
        'password' => Hash::make('qwer'),

        ]);

        DB::table('produtos')->insert([

        'categoria' => 'Flores Naturais',
        'categoria' => 'Plantas Ornamentais',
        'categoria' => 'Vasos e Cachepôs',
        'categoria' => 'Adubos e Insumos',

        ]);
    }
}
