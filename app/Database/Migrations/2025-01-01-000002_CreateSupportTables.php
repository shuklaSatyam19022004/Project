<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSupportTables extends Migration
{
    public function up()
    {
        // Contact Info (single row settings)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'auto_increment' => true],
            'phone'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'email'       => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'address'     => ['type' => 'TEXT', 'null' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'map_embed'   => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('contact_us', true);

        // FAQ
        $this->forge->addField([
            'id'       => ['type' => 'INT', 'auto_increment' => true],
            'question' => ['type' => 'VARCHAR', 'constraint' => 255],
            'answer'   => ['type' => 'TEXT', 'null' => true],
            'type'     => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'faqs'],
            'status'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('faq', true);

        // Portfolio
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'auto_increment' => true],
            'title'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'category'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'sort_order'  => ['type' => 'INT', 'default' => 0],
            'status'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('portfolio', true);

        // Enquiry (contact form submissions)
        $this->forge->addField([
            'id'      => ['type' => 'INT', 'auto_increment' => true],
            'name'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'email'   => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'subject' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'message' => ['type' => 'TEXT', 'null' => true],
            'date'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('enquiry', true);

        // Newsletter
        $this->forge->addField([
            'id'    => ['type' => 'INT', 'auto_increment' => true],
            'email' => ['type' => 'VARCHAR', 'constraint' => 150],
            'date'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('get_in_touch', true);
    }

    public function down()
    {
        $this->forge->dropTable('contact_us', true);
        $this->forge->dropTable('faq', true);
        $this->forge->dropTable('portfolio', true);
        $this->forge->dropTable('enquiry', true);
        $this->forge->dropTable('get_in_touch', true);
    }
}
