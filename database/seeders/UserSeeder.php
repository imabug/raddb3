<?php

namespace Database\Seeders;

use App\Enums\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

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
            'role' => Role::Staff,
        ],
        'Sameer Tipnis' => [
            'email' => 'tipnis@musc.edu',
            'role' => Role::Staff,
        ],
        'Jonathon Nye' => [
            'email' => 'nyej@musc.edu',
            'role' => Role::Staff,
        ],
        'David Coll' => [
            'email' => 'collsega@musc.edu',
            'role' => Role::Staff,
        ],
        'Saskya Arias-Soriano' => [
            'email' => 'ariassor@musc.edu',
            'role' => Role::Resident,
        ],
        'David Gregorisch' => [
            'email' => 'gregorid@musc.edu',
            'role' => Role::Resident,
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->users as $user => $info) {
            DB::table('users')->insert([
                'name' => $user,
                'email' => $info['email'],
                'email_verified_at' => now(),
                'role' => $info['role']->value,
            ]);
        }
    }
}
