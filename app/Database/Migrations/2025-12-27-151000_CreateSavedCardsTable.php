<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSavedCardsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'card_holder' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'card_number' => [
                'type'       => 'VARCHAR',
                'constraint' => '255', // In production, store a token or encrypted value
            ],
            'expiry' => [
                'type'       => 'VARCHAR',
                'constraint' => '10',
            ],
            'card_type' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'default'    => 'visa',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('saved_cards');
    }

    public function down()
    {
        $this->forge->dropTable('saved_cards');
    }
}
