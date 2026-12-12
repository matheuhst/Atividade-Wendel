<?php

namespace App\Controllers\Empresa;

use App\Controllers\BaseController;

class Candidaturas extends BaseController
{
    public function index()
    {
        $idUsuario = service('session')->get('id');

        if (!$idUsuario) {
            return redirect()->to('login');
        }

        $empresaModel = model('EmpresaModel');
        $candidaturaModel = model('CandidaturaModel');

        $empresa = $empresaModel
            ->where('id_usuario', $idUsuario)
            ->first();

        if (!$empresa) {
            return redirect()->to('empresa');
        }

        $dados['candidaturas'] = $candidaturaModel
            ->select('candidaturas.*, candidatos.nome as candidato, vagas.titulo as vaga')
            ->join('candidatos', 'candidatos.id = candidaturas.id_candidato')
            ->join('vagas', 'vagas.id = candidaturas.id_vaga')
            ->where('vagas.id_empresa', $empresa->id)
            ->findAll();

        return view('empresa/candidaturas', $dados);
    }

    public function alterarStatus($id)
    {
        $idUsuario = service('session')->get('id');

        if (!$idUsuario) {
            return redirect()->to('login');
        }

        $empresaModel = model('EmpresaModel');
        $candidaturaModel = model('CandidaturaModel');

        $empresa = $empresaModel
            ->where('id_usuario', $idUsuario)
            ->first();

        if (!$empresa) {
            return redirect()->to('empresa');
        }

        $candidatura = $candidaturaModel
            ->select('candidaturas.*')
            ->join('vagas', 'vagas.id = candidaturas.id_vaga')
            ->where('candidaturas.id', $id)
            ->where('vagas.id_empresa', $empresa->id)
            ->first();

        $status = $this->request->getPost('status');

        if ($candidatura) {
            if ($status === 'Aprovada' || $status === 'Rejeitada') {
                $candidaturaModel->update($id, [
                    'status' => $status
                ]);
            }
        }

        return redirect()->to('empresa/candidaturas');
    }
}