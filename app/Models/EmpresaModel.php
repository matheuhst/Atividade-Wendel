<?php

namespace App\Models;

use CodeIgniter\Model;

class EmpresaModel extends Model
{
    protected $table            = 'empresas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = ['nome', 'cnpj', 'email', 'cidade', 'id_usuario'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'nome'   => 'required|min_length[3]',
        'cnpj'   => 'required',
        'email'  => 'required',
        'cidade' => 'required'
    ];
}