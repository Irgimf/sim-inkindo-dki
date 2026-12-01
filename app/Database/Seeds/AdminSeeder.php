<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        if (defined('ENVIRONMENT') && ENVIRONMENT === 'production') {
            throw new \RuntimeException('AdminSeeder dilarang dijalankan di lingkungan production.');
        }

        $username = trim((string) env('SEED_ADMIN_USERNAME', 'admin'));
        $email    = trim((string) env('SEED_ADMIN_EMAIL', 'admin@inkindo-dki.org'));
        $password = (string) env('SEED_ADMIN_PASSWORD', '');

        if (strlen($password) < 8) {
            throw new \RuntimeException('Setel SEED_ADMIN_PASSWORD (minimal 8 karakter) di .env sebelum menjalankan AdminSeeder.');
        }

        $exists = $this->db->table('users')->where('username', $username)->countAllResults();
        if ($exists > 0) {
            return;
        }

        $this->db->table('users')->insert([
            'username' => $username,
            'name'     => 'Administrator',
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => 'admin',
        ]);
    }
}
