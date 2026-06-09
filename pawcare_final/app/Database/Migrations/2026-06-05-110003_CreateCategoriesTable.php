<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCategoriesTable extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE `categories` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(100) NOT NULL,
            `description` TEXT NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        $this->db->table('categories')->insertBatch([
            ['id' => 1, 'name' => 'Skincare', 'description' => 'Produk perawatan wajah seperti cleanser, toner, serum, dan moisturizer'],
            ['id' => 2, 'name' => 'Makeup', 'description' => 'Produk rias wajah seperti foundation, bedak, lipstik, dan maskara'],
            ['id' => 3, 'name' => 'Body Care', 'description' => 'Produk perawatan tubuh seperti lotion, scrub, dan sabun mandi'],
            ['id' => 4, 'name' => 'Hair Care', 'description' => 'Produk perawatan rambut seperti sampo, kondisioner, dan hair serum'],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('categories', true);
    }
}
