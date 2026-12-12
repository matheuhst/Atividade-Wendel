<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Empresas extends BaseController
{
    public function index()
    {
        $empresaModel = model('EmpresaModel');
        $dados['empresas'] = $empresaModel->findAll();
        return view('admin/empresas', $dados);
    }

    public function inserir()
    {
        $dados['msg'] = "";
        $dados['empresa'] = null;

        if ($this->request->is('post')) {

            $empresaModel = model('EmpresaModel');
            $usuarioModel = model('UsuarioModel');

            $dadosUsuario = [
                'nome' => $this->request->getPost('nome'),
                'usuario' => $this->request->getPost('usuario'),
                'senha' => $this->request->getPost('senha'),
                'tipo' => 'empresa'
            ];

            $db = \Config\Database::connect();
            $db->transBegin();

            $idUsuario = $usuarioModel->insert($dadosUsuario);

            if ($idUsuario) {

                $dadosEmpresa = [
                    'nome' => $this->request->getPost('nome'),
                    'cnpj' => $this->request->getPost('cnpj'),
                    'email' => $this->request->getPost('email'),
                    'cidade' => $this->request->getPost('cidade'),
                    'id_usuario' => $idUsuario
                ];

                if ($empresaModel->insert($dadosEmpresa)
                    && $db->transStatus()
                    && $db->transCommit()) {

                    return redirect()->to('admin/empresas');

                } else {
                    $db->transRollback();
                    $dados['msg'] = 'Erro ao cadastrar empresa.';
                }

            } else {
                $db->transRollback();
                $dados['msg'] = 'Erro ao cadastrar usuario.';
            }
        }

        return view('admin/empresas_form', $dados);
    }

    public function editar($id)
    {
        $empresaModel = model('EmpresaModel');
        $dados['empresa'] = $empresaModel->find($id);
        $dados['msg'] = '';

        if (!$dados['empresa']) {
            return redirect()->to('admin/empresas');
        }

        if ($this->request->is('post')) {

            $dadosEmpresa = [
                'nome' => $this->request->getPost('nome'),
                'cnpj' => $this->request->getPost('cnpj'),
                'email' => $this->request->getPost('email'),
                'cidade' => $this->request->getPost('cidade')
            ];

            if ($empresaModel->update($id, $dadosEmpresa)) {
                return redirect()->to('admin/empresas');
            } else {
                $dados['msg'] = "Erro ao editar empresa";
            }
        }

        return view('admin/empresas_form', $dados);
    }

    public function excluir($id)
    {
        $empresaModel = model('EmpresaModel');
        $empresa = $empresaModel->find($id);

        if (!$empresa) {
            return redirect()->to('admin/empresas');
        }

        if (!empty($empresa->id_usuario)) {
            return redirect()->to('admin/empresas')
                ->with('msg', 'Esta empresa possui uma conta vinculada e não pode ser excluída.');
        }

        $empresaModel->delete($id);

        return redirect()->to('admin/empresas');
    }
}