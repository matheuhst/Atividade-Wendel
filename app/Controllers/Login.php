<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Login extends BaseController
{
    public function cadastrar()
    {
        $data['msg'] = null;

        if($this->request->is('post')) {
            $usuarioModel = model('UsuarioModel');
            $dadosUsuario = $this->request->getPost();

            if($usuarioModel->insert($dadosUsuario)) {
                $data['msg'] = "Usuário cadastrado com sucesso";
            }
            else {
                $data['msg'] = "Erro ao cadastrar usuário.";
            }
        }
        return view('cadastrar', $data);
    }
}