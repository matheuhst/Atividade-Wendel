<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
class Candidatos extends BaseController
{
    public function index()
    {
        $candidatoModel = model('CandidatoModel');

        $dados['candidatos'] = $candidatoModel->findAll();

        return view('admin/candidatos', $dados);
    }
    public function inserir()
    {
        $dados['msg'] = "";

        if($this->request->is('post')) {
            $candidatoModel = model('CandidatoModel');
            $dadosCandidato = $this->request->getPost();

            if($candidatoModel->insert($dadosCandidato)) {
                return redirect()->to('admin/candidatos');
            } else {
                $dados['msg'] = "Erro ao salvar candidato";
            }
        }
        return view('admin/candidatos_form', $dados);
    }

    public function editar($id)
    {
        $candidatoModel = model('CandidatoModel');
        $dados['candidato'] = $candidatoModel->find($id);
        $dados['msg'] = '';

        if($this->request->is('post')) {
            $dadosCandidato = $this->request->getPost();

            if($candidatoModel->update($id, $dadosCandidato)) {
                return redirect()->to('admin/candidatos');
            } else {
                $dados['msg'] = "Erro ao editar candidato";
            }
        }

        return view('admin/candidatos_form', $dados);
    }

    public function excluir($id)
    {
        $candidatoModel = model('CandidatoModel');
        $candidatoModel->delete($id);

        return redirect()->to('admin/candidatos');
    }
}