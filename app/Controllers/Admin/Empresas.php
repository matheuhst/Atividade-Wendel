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

        if($this->request->is('post')) {
            $empresaModel = model('EmpresaModel');
            $dadosEmpresa = $this->request->getPost();

            if($empresaModel->insert($dadosEmpresa)) {
                return redirect()->to('admin/empresas');
            } else {
                $dados['msg'] = "Erro ao salvar empresa";
            }
        }

        return view('admin/empresas_form', $dados);
    }

    public function editar($id)
    {
        $empresaModel = model('EmpresaModel');
        $dados['empresa'] = $empresaModel->find($id);
        $dados['msg'] = '';

        if($this->request->is('post')) {
            $dadosEmpresa = $this->request->getPost();

            if($empresaModel->update($id, $dadosEmpresa)) {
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
        $empresaModel->delete($id);

        return redirect()->to('admin/empresas');
    }
}