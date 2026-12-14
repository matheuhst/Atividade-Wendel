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
            ->select("candidaturas.*, COALESCE(candidatos.nome, 'Candidato removido') AS candidato, vagas.titulo AS vaga", false)
            ->join('candidatos', 'candidatos.id = candidaturas.id_candidato', 'left')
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

        if (
            $candidatura
            && $candidatura->id_candidato !== null
            && ($status === 'Aprovada' || $status === 'Rejeitada')
        ) {
            $candidaturaModel->update($id, [
                'status' => $status
            ]);
        }

        return redirect()->to('empresa/candidaturas');
    }
}