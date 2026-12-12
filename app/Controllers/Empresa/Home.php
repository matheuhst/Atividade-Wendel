<?php

namespace App\Controllers\Empresa;
use App\Controllers\BaseController;
class Home extends BaseController
{
    public function index()
    {
        return view('empresa/home');
    }
}