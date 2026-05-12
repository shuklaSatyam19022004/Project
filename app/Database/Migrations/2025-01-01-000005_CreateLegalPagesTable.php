<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLegalPagesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'      => ['type' => 'INT', 'auto_increment' => true],
            'type'    => ['type' => 'VARCHAR', 'constraint' => 50],   // terms | privacy
            'title'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'content' => ['type' => 'LONGTEXT', 'null' => true],
            'status'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('legal_pages', true);

        // Seed default rows
        $this->db->table('legal_pages')->insertBatch([
            ['type' => 'terms',   'title' => 'Terms & Conditions', 'content' => '<p>Add your Terms & Conditions content here.</p>', 'status' => 1],
            ['type' => 'privacy', 'title' => 'Privacy Policy',     'content' => '<p>Add your Privacy Policy content here.</p>',     'status' => 1],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('legal_pages', true);
    }
}
