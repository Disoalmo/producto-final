<?php

namespace App\Controllers;


use App\Models\UsersModel;
use CodeIgniter\Controller;

class Register extends BaseController
{
    public function index()
    {
        return view("register");
    }

    public function store()
    {

        $name = $this->request->getPost("name");
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UsersModel();

        $user = $userModel->where('email', $email)->first();

        if ($user) {
            echo "este correo ya esta registrado";
            return redirect()->to('/');
        } else {
            $data = [
                "name" => $name,
                "email" => $email,
                "password" => $password
            ];

            $userModel->insert($data);

            echo "gracias por tu registro, inicia sesion";
            return redirect()->to('login');
        }

        
    }

    public function login()
    {
        return view("login");
    }


}
