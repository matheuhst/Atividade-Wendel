<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Candidaturas extends BaseController
{
    public function index()
    {
        $candidaturaModel = model('CandidaturaModel');
        $dados['candidaturas'] = $candidaturaModel->findAll();

        return view('admin/candidaturas', $dados);
    }

    public function inserir()
    {
        $dados['msg'] = "";

        $candidatoModel = model('CandidatoModel');
        $vagaModel = model('VagaModel');

        $dados['candidatos'] = $candidatoModel->findAll();
        $dados['vagas'] = [];

        if($vagaModel) {
            $dados['vagas'] = $vagaModel->findAll();
        } else {
            $dados['msg'] = "Modulo de vagas ainda indisponivel.";
            return view('admin/candidaturas_form', $dados);
        }

        if($this->request->is('post')) {
            $candidaturaModel = model('CandidaturaModel');
            $dadosCandidatura = $this->request->getPost();

            if($candidaturaModel->insert($dadosCandidatura)) {
                return redirect()->to('admin/candidaturas');
            } else {
                $dados['msg'] = "Erro ao salvar candidatura";
            }
        }

        return view('admin/candidaturas_form', $dados);
    }

    public function editar($id)
    {
        $candidaturaModel = model('CandidaturaModel');
        $candidatoModel = model('CandidatoModel');
        $vagaModel = model('VagaModel');

        $dados['candidatura'] = $candidaturaModel->find($id);
        $dados['candidatos'] = $candidatoModel->findAll();
        $dados['vagas'] = [];
        $dados['msg'] = '';

        if($vagaModel) {
            $dados['vagas'] = $vagaModel->findAll();
        } else {
            $dados['msg'] = "Modulo de vagas ainda indisponivel.";
            return view('admin/candidaturas_form', $dados);
        }

        if($this->request->is('post')) {
            $dadosCandidatura = $this->request->getPost();

            if($candidaturaModel->update($id, $dadosCandidatura)) {
                return redirect()->to('admin/candidaturas');
            } else {
                $dados['msg'] = "Erro ao editar candidatura";
            }
        }

        return view('admin/candidaturas_form', $dados);
    }

    public function excluir($id)
    {
        $candidaturaModel = model('CandidaturaModel');
        $candidaturaModel->delete($id);

        return redirect()->to('admin/candidaturas');
    }
}