<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePackagesTable extends Migration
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
            ],
            'router_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => false,
            ],
            'package_name' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => false,
            ],
            'package_type' => [
                'type' => 'ENUM',
                'constraint' => ['hotspot', 'pppoe'],
                'default' => 'hotspot',
                'null' => false,
            ],
            'profile_name' => [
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
            'description' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->addKey('user_id');
        $this->forge->addKey('router_id');
        $attributes = ['ENGINE' => 'InnoDB'];
        $this->forge->createTable('packages', true, $attributes);
    }

    public function down()
    {
        $this->forge->dropTable('packages', true);
    }
}
