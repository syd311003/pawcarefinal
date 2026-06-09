<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransactionsTable extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE `transactions` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `transaction_date` DATE NOT NULL,
            `item_id` INT UNSIGNED NOT NULL,
            `branch_id` INT UNSIGNED NULL,
            `type` ENUM('in', 'out') NOT NULL,
            `quantity` INT NOT NULL,
            `description` TEXT NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            CONSTRAINT `transactions_item_id_foreign`
                FOREIGN KEY (`item_id`) REFERENCES `items` (`id`)
                ON DELETE CASCADE ON UPDATE CASCADE,
            CONSTRAINT `transactions_branch_id_foreign`
                FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`)
                ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        $this->db->table('transactions')->insertBatch([
            ['id' => 1, 'transaction_date' => date('Y-m-d'), 'item_id' => 1, 'branch_id' => 1, 'type' => 'in', 'quantity' => 25, 'description' => 'Stok awal Facial Wash Brightening'],
            ['id' => 2, 'transaction_date' => date('Y-m-d'), 'item_id' => 3, 'branch_id' => 1, 'type' => 'in', 'quantity' => 30, 'description' => 'Stok awal Lip Cream Matte Rose'],
            ['id' => 3, 'transaction_date' => date('Y-m-d'), 'item_id' => 5, 'branch_id' => 1, 'type' => 'out', 'quantity' => 2, 'description' => 'Contoh transaksi barang keluar'],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('transactions', true);
    }
}
