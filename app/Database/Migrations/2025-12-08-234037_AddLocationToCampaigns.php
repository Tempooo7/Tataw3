<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLocationToCampaigns extends Migration
{
    public function up()
    {
        $fields = [
            'location' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'description',
            ],
        ];
        $this->forge->addColumn('campaigns', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('campaigns', 'location');
    }
}
