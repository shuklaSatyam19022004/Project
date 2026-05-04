<?php

namespace App\Models\Admin;

use CodeIgniter\Model;
class AdminModel extends Model{
    protected $table = 'user';

    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

    public function loginValify($email,$password){
        return $this->db->table($this->table)
        ->where('email',$email)
        ->where('password',$password)
        ->where('status',1)
        ->get()
        ->getRowArray();
    }

    public function getAdminData($id){
        return $this->db->table($this->table)
        ->where('id',$id)
        ->get()
        ->getRowArray();
    }

    public function updateProfile($id,$data){
        return $this->db->table($this->table)
        ->where('id',$id)
        ->update($data);
    }

   public function getContactById ($id){
    return $this->db->table("contact_us")
    ->where("id",$id)
    ->get()
    ->getRowArray();
}

public function updateContactUs($id,$data){
      return $this->db->table('contact_us')
        ->where('id',$id)
        ->update($data);
}

public function getNewsLetter(){
    return $this->db->table('get_in_touch')
    ->get()
    ->getResultArray();
}

public function getEnquryList(){
    return $this->db->table('enquiry')
    ->get()
    ->getResultArray();
}

public function getEnquiryById($id){
    return $this->db->table('enquiry')
    ->where('id',$id)
    ->get()
    ->getRowArray();
}

}