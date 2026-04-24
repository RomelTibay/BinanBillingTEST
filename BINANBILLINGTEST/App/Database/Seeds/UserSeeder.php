<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder{
    public function run(){

        $data = [
            'username' => 'admin',
            'full_name' => 'System Administrator',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'role' => 'admin',
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s')
        ];

        $user = $this->db->table('users')
            ->where('username', 'admin')
            ->get()
            ->getRow();

        if (!$user) {
            $this->db->table('users')->insert($data);
            echo "Admin user inserted!";
        }
        else {
            echo "Admin already exists";
        }

    }
}