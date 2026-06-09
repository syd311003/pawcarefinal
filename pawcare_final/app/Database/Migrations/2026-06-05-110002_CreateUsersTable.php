<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE `users` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(100) NOT NULL,
            `email` VARCHAR(100) NOT NULL,
            `password` VARCHAR(255) NOT NULL,
            `role` ENUM('superadmin','admin') NOT NULL DEFAULT 'admin',
            `branch_id` INT UNSIGNED NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `users_email_unique` (`email`),
            CONSTRAINT `users_branch_id_foreign`
                FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`)
                ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        $this->db->table('users')->insert([
            'id'        => 1,
            'name'      => 'Superadmin PawCare',
            'email'     => 'admin@pawcare.com',
            'password'  => '$2y$12$FonislpsGLMLI1v2.jZteeOnROzJ4hqQjufvz/Jr5EMJrj6pSZA1i',
            'role'      => 'superadmin',
            'branch_id' => null,
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('users', true);
    }
}
