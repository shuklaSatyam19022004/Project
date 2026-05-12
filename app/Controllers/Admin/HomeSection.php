<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\HomeSectionModel;

class HomeSection extends BaseController
{
    protected HomeSectionModel $model;

    private array $sections = [
        'service_categories' => ['table' => 'service_categories', 'label' => 'Service Categories', 'fields' => ['name','slug','sort_order','status']],
        'services'      => ['table' => 'services',      'label' => 'Services',        'fields' => ['category_id','title','slug','icon','banner_image','short_desc','overview','included_items','why_choose_title','why_choose_desc','why_choose_points','how_we_work','benefits','faq_items','cta_headline','cta_paragraph','cta_button','meta_title','meta_description','sort_order','status']],
        'banner'        => ['table' => 'banner',        'label' => 'Banner',          'fields' => ['title','subtitle','description','video_url','btn_text','btn_url','status']],
        'about'         => ['table' => 'manage_about',  'label' => 'About',           'fields' => ['title','description','image','experience','status']],
        'whychooseus'   => ['table' => 'whychooseus',   'label' => 'Why Choose Us',   'fields' => ['title','description','icon','image','sort_order','status']],
        'testimonials'  => ['table' => 'testimonial',   'label' => 'Testimonials',    'fields' => ['name','designation','review','image','rating','status']],
        'process'       => ['table' => 'process_steps', 'label' => 'Process Steps',   'fields' => ['step_number','title','description','icon','sort_order','status']],
        'partners'      => ['table' => 'partners',      'label' => 'Partners',        'fields' => ['name','logo','url','sort_order','status']],
        'blogs'         => ['table' => 'blog',          'label' => 'Blogs',           'fields' => ['title','slug','category','description','image','date','status']],
        'portfolio'     => ['table' => 'portfolio',     'label' => 'Portfolio',       'fields' => ['title','category','description','image','sort_order','status']],
        'faqs'          => ['table' => 'faq',           'label' => 'FAQs',            'fields' => ['question','answer','type','status']],
        'contact'       => ['table' => 'contact_us',    'label' => 'Contact Info',    'fields' => ['phone','email','address','description','map_embed']],
        'legal_pages'   => ['table' => 'legal_pages',   'label' => 'Legal Pages',     'fields' => ['type','title','content','status']],
    ];

    private array $imageFields = [
        'service_categories' => [],
        'services'      => ['icon','banner_image'],
        'about'         => ['image'],
        'whychooseus'   => ['image'],
        'testimonials'  => ['image'],
        'partners'      => ['logo'],
        'blogs'         => ['image'],
        'process'       => ['icon'],
        'portfolio'     => ['image'],
        'banner'        => [],
        'faqs'          => [],
        'contact'       => [],
        'legal_pages'   => [],
    ];

    public function __construct()
    {
        $this->model = new HomeSectionModel();
    }

    public function index(string $section)
    {
        if (!isset($this->sections[$section])) return redirect()->to('admin/dashboard');

        $cfg  = $this->sections[$section];
        $rows = $this->model->getAll($cfg['table']);

        // For services list: attach category name
        if ($section === 'services') {
            $cats = $this->model->getAll('service_categories');
            $catMap = array_column($cats, 'name', 'id');
            foreach ($rows as &$row) {
                $row['category_name'] = $catMap[$row['category_id']] ?? '-';
            }
        }

        $data = [
            'section'      => $section,
            'sectionLabel' => $cfg['label'],
            'rows'         => $rows,
            'fields'       => $cfg['fields'],
        ];
        return $this->adminFrontendLoad('home_sections/list', $data);
    }

    public function create(string $section)
    {
        if (!isset($this->sections[$section])) return redirect()->to('admin/dashboard');

        $cfg  = $this->sections[$section];
        $data = [
            'section'      => $section,
            'sectionLabel' => $cfg['label'],
            'fields'       => $cfg['fields'],
            'row'          => null,
            'categories'   => $section === 'services' ? $this->model->getAll('service_categories') : [],
        ];
        return $this->adminFrontendLoad('home_sections/form', $data);
    }

    public function store(string $section)
    {
        if (!isset($this->sections[$section])) return redirect()->to('admin/dashboard');

        $cfg    = $this->sections[$section];
        $insert = $this->buildData($section, $cfg['fields']);
        $this->model->insert($cfg['table'], $insert);
        return redirect()->to("admin/sections/{$section}")->with('success', 'Record added successfully.');
    }

    public function edit(string $section, int $id)
    {
        if (!isset($this->sections[$section])) return redirect()->to('admin/dashboard');

        $cfg  = $this->sections[$section];
        $data = [
            'section'      => $section,
            'sectionLabel' => $cfg['label'],
            'fields'       => $cfg['fields'],
            'row'          => $this->model->getById($cfg['table'], $id),
            'categories'   => $section === 'services' ? $this->model->getAll('service_categories') : [],
        ];
        return $this->adminFrontendLoad('home_sections/form', $data);
    }

    public function update(string $section, int $id)
    {
        if (!isset($this->sections[$section])) return redirect()->to('admin/dashboard');

        $cfg    = $this->sections[$section];
        $update = $this->buildData($section, $cfg['fields'], $id);
        $this->model->update($cfg['table'], $id, $update);
        return redirect()->to("admin/sections/{$section}")->with('success', 'Record updated successfully.');
    }

    public function delete(string $section, int $id)
    {
        if (!isset($this->sections[$section])) return redirect()->to('admin/dashboard');

        $cfg = $this->sections[$section];
        $this->model->delete($cfg['table'], $id);
        return redirect()->to("admin/sections/{$section}")->with('success', 'Record deleted.');
    }

    public function toggleStatus(string $section, int $id)
    {
        if (!isset($this->sections[$section])) return redirect()->to('admin/dashboard');

        $cfg = $this->sections[$section];
        $this->model->toggleStatus($cfg['table'], $id);
        return redirect()->to("admin/sections/{$section}")->with('success', 'Status updated.');
    }

    private function buildData(string $section, array $fields, int $editId = 0): array
    {
        $data      = [];
        $imgFields = $this->imageFields[$section] ?? [];

        foreach ($fields as $field) {
            if (in_array($field, $imgFields)) {
                $file = $this->request->getFile($field);
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(FCPATH . 'assets/uploads/', $newName);
                    $data[$field] = 'assets/uploads/' . $newName;
                } elseif ($editId) {
                    $existing     = $this->model->getById($this->sections[$section]['table'], $editId);
                    $data[$field] = $existing[$field] ?? '';
                }
            } else {
                $data[$field] = $this->request->getPost($field) ?? '';
            }
        }
        return $data;
    }
}
