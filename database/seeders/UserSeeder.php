<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pharmacie;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin principal
        User::create([
            'name' => 'Admin MediPlus',
            'email' => 'admin@mediplus.tg',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'telephone' => '90000000',
            'adresse' => 'Lomé, Togo',
        ]);

        // Pharmaciens
        $pharmacies = Pharmacie::all();

        foreach ($pharmacies as $index => $pharmacie) {
            User::create([
                'name' => 'Pharmacien ' . $pharmacie->nom,
                'email' => 'pharmacien' . ($index + 1) . '@mediplus.tg',
                'password' => Hash::make('password'),
                'role' => 'pharmacien',
                'pharmacie_id' => $pharmacie->id,
                'telephone' => '90' . str_pad($index + 10, 6, '0', STR_PAD_LEFT),
                'adresse' => $pharmacie->adresse . ', ' . $pharmacie->ville,
            ]);
        }

        // Clients
        $clients = [
            ['name' => 'Jean Koffi', 'email' => 'client1@mediplus.tg', 'telephone' => '91000001'],
            ['name' => 'Marie Adjo', 'email' => 'client2@mediplus.tg', 'telephone' => '91000002'],
            ['name' => 'Pierre Gbeckor', 'email' => 'client3@mediplus.tg', 'telephone' => '91000003'],
        ];

        foreach ($clients as $client) {
            User::create([
                'name' => $client['name'],
                'email' => $client['email'],
                'password' => Hash::make('password'),
                'role' => 'client',
                'telephone' => $client['telephone'],
                'adresse' => 'Lomé, Togo',
            ]);
        }

        // Créer 10 clients supplémentaires
        User::factory()->count(10)->create([
            'role' => 'client',
            'pharmacie_id' => null,
        ]);
    }
}
