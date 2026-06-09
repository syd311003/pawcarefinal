<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSuperadminRoleToUsers extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE `users` MODIFY `role` ENUM('superadmin','admin') NOT NULL DEFAULT 'admin'");
        $this->db->query("UPDATE `users` SET `role` = 'superadmin' WHERE `id` = (SELECT id FROM (SELECT MIN(id) AS id FROM users) AS first_user)");
    }

    public function down()
    {
        $this->db->query("UPDATE `users` SET `role` = 'admin' WHERE `role` = 'superadmin'");
        $this->db->query("ALTER TABLE `users` MODIFY `role` ENUM('admin') NOT NULL DEFAULT 'admin'");
    }
}
