<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\Admin\AdminModel;

class Login extends BaseController{
    protected $adminModel;
    protected $validation;
    public function __construct(){
        $this->adminModel = new AdminModel();
        $this->validation =  \Config\Services::validation();
    }
    public function index(){
        if($this->session->has('isAdminLoggedIn') && $this->session->get('isAdminLoggedIn')){ 
            return redirect()->to('admin/dashboard');
        }
        return view('admin/login');
    }
    public function dashboard(){
        if($this->session->has('isAdminLoggedIn') && $this->session->get('isAdminLoggedIn')){ 
            return $this->adminFrontendLoad('index');
        }
        return redirect()->to('admin-login');
    }
    public function logout(){
        $this->session->destroy();
        return redirect()->to('admin-login');
    }
    public function adminlogin(){

        if ($this->request->getMethod() == "POST") {
            $rules = [
                "email" => [
                    "label" => "Email", 
                    "rules" => "required|valid_email"
                ],
                "password" => [
                    "label" => "Password", 
                    "rules" => "required"
                ]
            ];
    
            if ($this->validate($rules)) {
                $email = $this->request->getpost('email');
                $password = md5($this->request->getpost('password'));
        
        $adminData = $this->adminModel->loginValify($email,$password);
        if($adminData){
        $this->session->set('admin_id',$adminData['id']);
        $this->session->set('adminname',$adminData['name']);
        $this->session->set('isAdminLoggedIn',true);
        echo 1;
    }else{
        echo 2;
    }
}else{
    echo 2;
}
}else{
    echo 2;
}
    }

    public function profile(){
        $id = session()->get('admin_id');
        $data['profile'] = $this->adminModel->getAdminData($id);
        return $this->adminFrontendLoad('profile',$data);
    }

    public function updateProfile(){
        $id = $this->request->getPost('id');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $data = [
            "email" =>$email,
            "date" => date('Y-m-d H:i:s'),
            "password" => md5($password),
        ];

        $update = $this->adminModel->updateProfile($id,$data);
        if($update){
            session()->set('admin_email',$email);
            echo '1';
        }else{
            echo '2';
        }
    }

}