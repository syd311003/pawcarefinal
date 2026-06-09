<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateItemsTable extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE `items` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `item_code` VARCHAR(50) NOT NULL,
            `name` VARCHAR(150) NOT NULL,
            `category_id` INT UNSIGNED NOT NULL,
            `branch_id` INT UNSIGNED NULL,
            `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            `stock` INT NOT NULL DEFAULT 0,
            `status` ENUM('available', 'unavailable') NOT NULL DEFAULT 'unavailable',
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `items_item_code_unique` (`item_code`),
            CONSTRAINT `items_category_id_foreign`
                FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
                ON DELETE RESTRICT ON UPDATE CASCADE,
            CONSTRAINT `items_branch_id_foreign`
                FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`)
                ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        $this->db->table('items')->insertBatch([
            ['id' => 1, 'item_code' => 'SK001', 'name' => 'Facial Wash Brightening 100 ml', 'category_id' => 1, 'branch_id' => 1, 'price' => 45000.00, 'stock' => 25, 'status' => 'available'],
            ['id' => 2, 'item_code' => 'SK002', 'name' => 'Moisturizer Hyaluronic Acid 50 ml', 'category_id' => 1, 'branch_id' => 1, 'price' => 78000.00, 'stock' => 18, 'status' => 'available'],
            ['id' => 3, 'item_code' => 'MU001', 'name' => 'Lip Cream Matte Rose', 'category_id' => 2, 'branch_id' => 1, 'price' => 52000.00, 'stock' => 30, 'status' => 'available'],
            ['id' => 4, 'item_code' => 'MU002', 'name' => 'Compact Powder Natural Beige', 'category_id' => 2, 'branch_id' => 1, 'price' => 65000.00, 'stock' => 15, 'status' => 'available'],
            ['id' => 5, 'item_code' => 'BC001', 'name' => 'Body Lotion Whitening 200 ml', 'category_id' => 3, 'branch_id' => 1, 'price' => 48000.00, 'stock' => 20, 'status' => 'available'],
            ['id' => 6, 'item_code' => 'HC001', 'name' => 'Hair Serum Anti Frizz 60 ml', 'category_id' => 4, 'branch_id' => 1, 'price' => 59000.00, 'stock' => 12, 'status' => 'available'],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('items', true);
    }
}
