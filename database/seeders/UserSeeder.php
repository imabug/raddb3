<?php

namespace Database\Seeders;

use App\Enums\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Array of users to seed the database with
     *
     * @var array
     */
    protected $users = [
        'Eugene Mah' => [
            'email' => 'maheug@musc.edu',
            'email_verified_at' => now(),
            'role' => Role::Staff->getLabel(),
        ],
        'Sameer Tipnis' => [
            'email' => 'tipnis@musc.edu',
            'email_verified_at' => now(),
            'role' => Role::Staff->getLabel(),
        ],
        'Jonathon Nye' => [
            'email' => 'nyej@musc.edu',
            'email_verified_at' => now(),
            'role' => Role::Staff->getLabel(),
        ],
        'David Coll' => [
            'email' => 'collsega@musc.edu',
            'email_verified_at' => now(),
            'role' => Role::Staff->getLabel(),
        ],
        'Saskya Arias-Soriano' => [
            'email' => 'ariassor@musc.edu',
            'email_verified_at' => now(),
            'role' => Role::Resident->getLabel(),
        ],
        'David Gregorisch' => [
            'email' => 'gregorid@musc.edu',
            'email_verified_at' => now(),
            'role' => Role::Resident->getLabel(),
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
    }
}
