<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateResellerPackagesTable extends Migration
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
            'reseller_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
                'comment' => 'User ID with role=reseller',
            ],
            'package_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
            'reseller_price' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
                'default' => '0.00',
                'null' => false,
                'comment' => 'Custom price set by admin for this reseller',
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default' => 'active',
                'null' => false,
            ],
            'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('reseller_id');
        $this->forge->addKey('package_id');
        $attributes = ['ENGINE' => 'InnoDB'];
        $this->forge->createTable('reseller_packages', true, $attributes);
    }

    public function down()
    {
        $this->forge->dropTable('reseller_packages', true);
    }
}
