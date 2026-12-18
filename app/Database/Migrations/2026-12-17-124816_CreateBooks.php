<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBooks extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'judul'         => ['type' => 'VARCHAR', 'constraint' => 200],
            'penulis'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'isbn'          => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'tahun'         => ['type' => 'SMALLINT', 'constraint' => 4, 'null' => true],
            'sinopsis'      => ['type' => 'TEXT', 'null' => true],
            'cover'         => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'stok_total'    => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'stok_tersedia' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('books');
    }

    public function down()
    {
        $this->forge->dropTable('books');
    }
}
