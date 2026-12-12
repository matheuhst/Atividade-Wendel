<?php

namespace App\Controllers;

class Login extends BaseController
{
    public function index()
    {
        $data['msg'] = null;

        if ($this->request->is('post')) {

            $auth = service('auth');

            $usuario = $this->request->getPost('usuario');
            $senha = $this->request->getPost('senha');

            if ($auth->login($usuario, $senha)) {

                $tipo = service('session')->get('tipo');

                if ($tipo == 'admin') {
                    return redirect()->to('admin');
                }

                if ($tipo == 'empresa') {
                    return redirect()->to('empresa');
                }

                if ($tipo == 'candidato') {
                    return redirect()->to('candidato');
                }

                $auth->logout();
                $data['msg'] = 'Tipo de usuário inválido.';

            } else {
                $data['msg'] = 'Usuário e/ou senha incorretos.';
            }
        }

        return view('login', $data);
    }

    public function cadastrar()
    {
        $data['msg'] = null;

        if ($this->request->is('post')) {

            $usuarioModel = model('UsuarioModel');
            $candidatoModel = model('CandidatoModel');

            $dadosUsuario = [
                'nome' => $this->request->getPost('nome'),
                'usuario' => $this->request->getPost('usuario'),
                'senha' => $this->request->getPost('senha'),
                'tipo' => 'candidato'
            ];

            $db = \Config\Database::connect();
            $db->transBegin();

            $idUsuario = $usuarioModel->insert($dadosUsuario);

            if ($idUsuario) {

                $dadosCandidato = [
                    'nome' => $this->request->getPost('nome'),
                    'email' => $this->request->getPost('email'),
                    'telefone' => $this->request->getPost('telefone'),
                    'id_usuario' => $idUsuario
                ];

                if ($candidatoModel->insert($dadosCandidato)
                    && $db->transStatus()) {

                    $db->transCommit();
                    $data['msg'] = 'Candidato cadastrado com sucesso!';

                } else {
                    $db->transRollback();
                    $data['msg'] = 'Erro ao cadastrar candidato.';
                }

            } else {
                $db->transRollback();
                $data['msg'] = 'Erro ao cadastrar usuario.';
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