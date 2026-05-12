<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ServiceCategoryAndDetails extends Migration
{
    public function up()
    {
        // Service Categories
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'slug'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'sort_order' => ['type' => 'INT', 'default' => 0],
            'status'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('service_categories', true);

        // Drop old services and recreate with full detail fields
        $this->forge->dropTable('services', true);

        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'auto_increment' => true],
            'category_id'         => ['type' => 'INT', 'default' => 0],
            'title'               => ['type' => 'VARCHAR', 'constraint' => 255],
            'slug'                => ['type' => 'VARCHAR', 'constraint' => 255],
            'icon'                => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'banner_image'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'short_desc'          => ['type' => 'TEXT', 'null' => true],
            'overview'            => ['type' => 'TEXT', 'null' => true],
            'included_items'      => ['type' => 'TEXT', 'null' => true],  // newline-separated
            'why_choose_title'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'why_choose_desc'     => ['type' => 'TEXT', 'null' => true],
            'why_choose_points'   => ['type' => 'TEXT', 'null' => true],  // JSON: [{title,desc}]
            'sort_order'          => ['type' => 'INT', 'default' => 0],
            'status'              => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('services', true);
    }

    public function down()
    {
        $this->forge->dropTable('service_categories', true);
        $this->forge->dropTable('services', true);
    }
}
