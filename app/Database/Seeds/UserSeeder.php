<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama'     => 'Administrator Perpustakaan',
                'email'    => 'admin@perpustakaan.ac.id',
                'password_env' => 'SEED_ADMIN_PASSWORD',
                'no_hp'    => '081234567890',
                'role'     => 'admin',
            ],
            [
                'nama'     => 'Nadia Putri Maharani',
                'email'    => 'nadia.maharani@perpustakaan.ac.id',
                'password_env' => 'SEED_MEMBER_PASSWORD',
                'no_hp'    => '081298765431',
                'role'     => 'anggota',
            ],
            [
                'nama'     => 'Fajar Ramadhan Pratama',
                'email'    => 'fajar.pratama@perpustakaan.ac.id',
                'password_env' => 'SEED_MEMBER_PASSWORD',
                'no_hp'    => '082134567890',
                'role'     => 'anggota',
            ],
        ];

        foreach ($users as $user) {
            $exists = $this->db->table('users')
                ->where('email', $user['email'])
                ->countAllResults();

            if ($exists > 0) {
                continue;
            }

            $passwordEnv = $user['password_env'];
            $password = (string) env($passwordEnv);

            if (strlen($password) < 8) {
                throw new RuntimeException($passwordEnv . ' must be configured with at least 8 characters before seeding users.');
            }

            unset($user['password_env']);
            $user['password'] = password_hash($password, PASSWORD_DEFAULT);
            $this->db->table('users')->insert($user);
        }
    }
}
