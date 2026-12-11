<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Login extends BaseController
{
    public function index()
    {
        $data['msg'] = null;

        if($this->request->is('post')) {
            //importar a classe "serviço" Auth
            $auth = service('auth');
            $usuario = $this->request->getPost('usuario');
            $senha   = $this->request->getPost('senha');

            if ($auth->login($usuario, $senha)) {
                return redirect()->to('admin');
            } else {
                $data['msg'] = "Usuário e/ou senha incorretos";
            }
        }

        return view('login', $data);
    }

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

    public function logout()
    {
        service('auth')->logout();
        return redirect()->to('login');
    }
}