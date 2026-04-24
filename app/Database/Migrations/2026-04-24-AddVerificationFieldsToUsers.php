<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVerificationFieldsToUsers extends Migration
{
    protected $table = 'users';

    public function up()
    {
        // Add new columns to users table
        $this->db->query("ALTER TABLE {$this->table} ADD COLUMN is_verified TINYINT(1) DEFAULT 0");
        $this->db->query("ALTER TABLE {$this->table} ADD COLUMN verification_token VARCHAR(255) NULL");
        $this->db->query("ALTER TABLE {$this->table} ADD COLUMN verified_at DATETIME NULL");
    }

    public function down()
    {
        $this->db->query("ALTER TABLE {$this->table} DROP COLUMN is_verified");
        $this->db->query("ALTER TABLE {$this->table} DROP COLUMN verification_token");
        $this->db->query("ALTER TABLE {$this->table} DROP COLUMN verified_at");
    }
}