<?php

namespace app\controllers;

use App\Controllers\BaseController;
use codeIgniter\Controller;
use App\Models\ImagesModel;
use CodeIgniter\Model;
use App\Models\UsersModel;

class Dashboard extends BaseController{
public function verify(){
$email = $this->request->getPost("email");
        $password = $this->request->getPost("password");

        $userModel = new UsersModel();
        $user = $userModel->where('email', $email)->first();

        if($user){
            $user = $userModel->where('email', $email)->first();
            if($password === $user["password"]){
                session()->set([
                    "user_id" => $user["id"],
                    "name" => $user["name"],
                    "logged_in" => true
                ]);

                return redirect()->to('show');

            } else {
            echo "tu contraseña o correo son incorrectos";
            return redirect()->to('login');
            }
        }
}

public function add()
    {

        if ($this->request->getMethod() === "POST") {
            
        $userID = session()->get("user_id");

            $image = $this->request->getFile("image"); 

            if ($image->isValid()) {

                $newName = $image->getRandomName();
                $image->move(ROOTPATH . 'public/uploads', $newName);

                $imagesModel = new ImagesModel();

                $imagesModel->save([
                    "image_name" => $newName,
                    "user_id" => $userID
                ]);

            return redirect()->to('show');
        }
    }

    }



    public function show(){
            $userID = session()->get("user_id");
    $imagesModel = new ImagesModel();

    $data["images"] = $imagesModel->where("user_id", $userID)->findAll();
    

    return view("dashboard", $data);
    }


    public function eliminate($id){

    $model = new ImagesModel();
    $image = $model->find($id);

    if($image){

        $ruta = FCPATH . 'uploads/' . $image['image_name'];

        if(file_exists($ruta)){
            unlink($ruta);
        }

        $model->delete($id);
    }

    return redirect()->back();

    }


    public function destroy() {
    session()->destroy();

    return redirect()->to('login');
}


    }

