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
        $usuarioModel = model('UsuarioModel');
        $db = \Config\Database::connect();

        $empresa = $empresaModel->find($id);

        if (!$empresa) {
            return redirect()->to('admin/empresas')
                ->with('msg', 'Empresa não encontrada.');
        }

        $idUsuario = $empresa->id_usuario;

        if (!$db->transBegin()) {
            return redirect()->to('admin/empresas')
                ->with('msg', 'Não foi possível iniciar a exclusão.');
        }

        $vagas = $db->table('vagas')
            ->select('id')
            ->where('id_empresa', $id)
            ->get()
            ->getResultArray();

        $idsVagas = array_column($vagas, 'id');
        $ok = true;

        if (!empty($idsVagas)) {
            $ok = $db->table('candidaturas')
                ->whereIn('id_vaga', $idsVagas)
                ->update(['status' => 'Rejeitada']);
        }

        if ($ok) {
            $ok = $db->table('vagas')
                ->where('id_empresa', $id)
                ->update([
                    'status' => 'Fechada',
                    'id_empresa' => null
                ]);
        }

        if ($ok) {
            $ok = $empresaModel->delete($id);
        }

        if ($ok && !empty($idUsuario)) {
            $ok = $usuarioModel->delete($idUsuario);
        }

        if (!$ok || !$db->transStatus()) {
            $db->transRollback();

            return redirect()->to('admin/empresas')
                ->with('msg', 'Não foi possível excluir a empresa; nenhuma alteração foi confirmada.');
        }

        if (!$db->transCommit()) {
            $db->transRollback();

            return redirect()->to('admin/empresas')
                ->with('msg', 'Não foi possível confirmar a exclusão.');
        }

        return redirect()->to('admin/empresas')
            ->with('msg', 'Empresa excluída; vagas fechadas e candidaturas rejeitadas.');
    }
}