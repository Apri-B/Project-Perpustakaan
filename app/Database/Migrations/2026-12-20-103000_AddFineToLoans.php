<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFineToLoans extends Migration
{
    public function up()
    {
        $this->forge->addColumn('loans', [
            'denda' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'default'    => 0,
            ],
        ]);

        $this->db->query(
            'UPDATE loans SET denda = GREATEST(DATEDIFF(tgl_kembali, jatuh_tempo), 0) * ? WHERE tgl_kembali IS NOT NULL',
            [\App\Libraries\LoanFine::RATE_PER_DAY],
        );
    }

    public function down()
    {
        $this->forge->dropColumn('loans', 'denda');
    }
}
