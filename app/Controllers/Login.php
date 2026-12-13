<?php

namespace App\Controllers;

class Login extends BaseController
{
    public function index()
    {
        $data['msg'] = service('session')->getFlashdata('msg');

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
    public function cadastrarEmpresa()
    {
        $dadosEmpresa = [
            'nome' => '',
            'cnpj' => '',
            'email' => '',
            'cidade' => ''
        ];

        $dados = [
            'msg' => null,
            'empresa' => (object) $dadosEmpresa,
            'usuario' => ''
        ];

        if ($this->request->is('post')) {
            $dadosEmpresa = [
                'nome' => $this->request->getPost('nome'),
                'cnpj' => $this->request->getPost('cnpj'),
                'email' => $this->request->getPost('email'),
                'cidade' => $this->request->getPost('cidade')
            ];

            $usuario = $this->request->getPost('usuario');
            $senha = $this->request->getPost('senha');

            $dados['empresa'] = (object) $dadosEmpresa;
            $dados['usuario'] = $usuario;

            $usuarioModel = model('UsuarioModel');
            $empresaModel = model('EmpresaModel');
            $db = \Config\Database::connect();

            if (!$db->transBegin()) {
                $dados['msg'] = 'Não foi possível iniciar o cadastro.';
                return view('cadastrar_empresa', $dados);
            }

            $idUsuario = $usuarioModel->insert([
                'nome' => $dadosEmpresa['nome'],
                'usuario' => $usuario,
                'senha' => $senha,
                'tipo' => 'empresa'
            ]);

            if (!$idUsuario) {
                $db->transRollback();

                $dados['msg'] = implode(' ', $usuarioModel->errors())
                    ?: 'Não foi possível cadastrar a conta da empresa.';

                return view('cadastrar_empresa', $dados);
            }

            $dadosEmpresa['id_usuario'] = $idUsuario;

            if (!$empresaModel->insert($dadosEmpresa) || !$db->transStatus()) {
                $db->transRollback();

                $dados['msg'] = implode(' ', $empresaModel->errors())
                    ?: 'Não foi possível cadastrar os dados da empresa.';

                return view('cadastrar_empresa', $dados);
            }

            if (!$db->transCommit()) {
                $db->transRollback();

                $dados['msg'] = 'Não foi possível concluir o cadastro.';
                return view('cadastrar_empresa', $dados);
            }

            return redirect()->to('login')
                ->with('msg', 'Empresa cadastrada. Entre com seu usuário e senha.');
        }

        return view('cadastrar_empresa', $dados);
}

    public function logout()
    {
        service('auth')->logout();

        return redirect()->to('login');
    }
}