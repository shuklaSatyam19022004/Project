<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddServiceDetailFields extends Migration
{
    public function up()
    {
        $fields = [
            'how_we_work'     => ['type' => 'TEXT', 'null' => true, 'after' => 'why_choose_points'],
            'benefits'        => ['type' => 'TEXT', 'null' => true, 'after' => 'how_we_work'],
            'faq_items'       => ['type' => 'TEXT', 'null' => true, 'after' => 'benefits'],
            'cta_headline'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'faq_items'],
            'cta_paragraph'   => ['type' => 'TEXT', 'null' => true, 'after' => 'cta_headline'],
            'cta_button'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'cta_paragraph'],
            'meta_title'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'cta_button'],
            'meta_description'=> ['type' => 'TEXT', 'null' => true, 'after' => 'meta_title'],
        ];
        $this->forge->addColumn('services', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('services', ['how_we_work','benefits','faq_items','cta_headline','cta_paragraph','cta_button','meta_title','meta_description']);
    }
}
