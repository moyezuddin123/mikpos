<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVouchersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
                'null' => false,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
                'comment' => 'Owner/Admin user ID',
            ],
            'router_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
            'reseller_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
                'comment' => 'Reseller who created this voucher, NULL if created by admin',
            ],
            'package_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
            ],
            'voucher_code' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => false,
            ],
            'voucher_type' => [
                'type' => 'ENUM',
                'constraint' => ['hotspot', 'pppoe'],
                'default' => 'hotspot',
                'null' => false,
            ],
            'username' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => false,
            ],
            'password' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'profile' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => false,
            ],
            'price' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => '0.00',
                'null' => false,
            ],
            'validity_days' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 30,
                'null' => false,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['unused', 'active', 'expired', 'sold'],
                'default' => 'unused',
                'null' => false,
            ],
            'sold_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'expires_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey('router_id');
        $this->forge->addKey('reseller_id');
        $this->forge->addKey('voucher_code');
        $attributes = ['ENGINE' => 'InnoDB'];
        $this->forge->createTable('vouchers', true, $attributes);
    }

    public function down()
    {
        $this->forge->dropTable('vouchers', true);
    }
}
