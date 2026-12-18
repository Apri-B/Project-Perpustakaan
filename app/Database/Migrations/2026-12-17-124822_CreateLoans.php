<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLoans extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'book_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tgl_pinjam'  => ['type' => 'DATE'],
            'jatuh_tempo' => ['type' => 'DATE'],
            'tgl_kembali' => ['type' => 'DATE', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('book_id', 'books', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('loans');
    }

    public function down()
    {
        $this->forge->dropTable('loans');
    }
}
