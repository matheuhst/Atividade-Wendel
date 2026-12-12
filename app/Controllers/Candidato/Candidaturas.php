<?php

namespace App\Controllers\Candidato;
use App\Controllers\BaseController;
class Candidaturas extends BaseController
{
    public function index()
    {
        $idUsuario = service('session')->get('id');
        if (!$idUsuario) {
            return redirect()->to('login');
        }
        $candidatoModel = model('CandidatoModel');
        $candidaturaModel = model('CandidaturaModel');

        $candidato = $candidatoModel
            ->where('id_usuario', $idUsuario)
            ->first();

        if (!$candidato) {
            return redirect()->to('candidato');
        }

        $dados['candidaturas'] = $candidaturaModel
            ->select('candidaturas.*, vagas.titulo as vaga')
            ->join('vagas', 'vagas.id = candidaturas.id_vaga')
            ->where('candidaturas.id_candidato', $candidato->id)
            ->findAll();

        return view('candidato/candidaturas', $dados);
    }
    public function solicitar($idVaga)
    {
        $idUsuario = service('session')->get('id');

        if (!$idUsuario) {
            return redirect()->to('login');
        }

        $candidatoModel = model('CandidatoModel');
        $candidaturaModel = model('CandidaturaModel');
        $vagaModel = model('VagaModel');

        $candidato = $candidatoModel
            ->where('id_usuario', $idUsuario)
            ->first();

        if (!$candidato || !$vagaModel) {
            return redirect()->to('candidato');
        }

        $vaga = $vagaModel
            ->where('id', $idVaga)
            ->where('status', 'Aberta')
            ->first();

        if (!$vaga) {
            return redirect()->to('candidato');
        }

        $candidatura = $candidaturaModel
            ->where('id_candidato', $candidato->id)
            ->where('id_vaga', $idVaga)
            ->first();

        if (!$candidatura) {

            $dados = [
                'id_candidato' => $candidato->id,
                'id_vaga' => $idVaga,
                'data' => date('Y-m-d H:i:s'),
                'status' => 'Pendente'
            ];

            $candidaturaModel->insert($dados);
        }

        return redirect()->to('candidato/candidaturas');
    }
}