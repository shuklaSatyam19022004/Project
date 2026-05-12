<?php

use CodeIgniter\Database\Database;



function pageTitle($id)
{
    $db = \Config\Database::connect();
    $builder = $db->table('page_title');
    $builder->where('id', $id);
    $result = $builder->get();
    return $result->getRowArray();
}

function getContact()
{
    $db = \Config\Database::connect();
    $builder = $db->table('contact_us');
    $result = $builder->get();
    return $result->getRowArray();
}