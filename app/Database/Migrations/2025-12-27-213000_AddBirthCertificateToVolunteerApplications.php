<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBirthCertificateToVolunteerApplications extends Migration
{
    public function up()
    {
        $fields = [
            'birth_certificate' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'status',
            ],
        ];

        $this->forge->addColumn('volunteer_applications', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('volunteer_applications', 'birth_certificate');
    }
}
