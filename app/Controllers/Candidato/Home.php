<?php
namespace App\Controllers\Candidato;

use App\Controllers\BaseController;
class Home extends BaseController
{
    public function index()
    {
        return view('candidato/home');
    }
}