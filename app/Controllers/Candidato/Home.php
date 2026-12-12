<?php

namespace App\Controllers\Candidato;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index()
    {
        $candidatoModel = model('CandidatoModel');

        $idUsuario = service('session')->get('id');

        $dados['candidato'] = null;

        if ($idUsuario) {
            $dados['candidato'] = $candidatoModel
                ->where('id_usuario', $idUsuario)
                ->first();
        }

        return view('candidato/home', $dados);
    }
}