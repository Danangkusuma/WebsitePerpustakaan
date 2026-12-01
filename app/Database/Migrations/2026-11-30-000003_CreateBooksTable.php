<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBooksTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'category_id' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'isbn' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'judul' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'penulis' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'penerbit' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'tahun_terbit' => [
                'type' => 'YEAR',
            ],
            'sinopsis' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'cover_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'stok_total' => [
                'type'       => 'INT',
                'default'    => 1,
                'unsigned'   => true,
            ],
            'stok_tersedia' => [
                'type'       => 'INT',
                'default'    => 1,
                'unsigned'   => true,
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
        $this->forge->addUniqueKey('isbn');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('books');
    }

    public function down(): void
    {
        $this->forge->dropTable('books');
    }
}
