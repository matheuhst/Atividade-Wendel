<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $vagaModel = model('VagaModel');
        $dados['vagas'] = $vagaModel
            ->where('status', 'Aberta')
            ->findAll();
        return view('vagas_publicas', $dados);
    }
}
