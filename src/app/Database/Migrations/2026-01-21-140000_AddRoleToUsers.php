<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRoleToUsers extends Migration
{
    public function up()
    {
        $fields = [
            'role' => [
                'type' => 'ENUM',
                'constraint' => ['admin', 'reseller'],
                'default' => 'admin',
                'null' => false,
                'after' => 'password'
            ],
        ];
        $this->forge->addColumn('users', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'role');
    }
}
