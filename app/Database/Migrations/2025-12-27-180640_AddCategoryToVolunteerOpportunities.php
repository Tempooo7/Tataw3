<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCategoryToVolunteerOpportunities extends Migration
{
    public function up()
    {
        $fields = [
            'category' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'location'
            ],
        ];
        $this->forge->addColumn('volunteer_opportunities', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('volunteer_opportunities', 'category');
    }
}
