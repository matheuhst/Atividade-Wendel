<?php

namespace App\Models;

use CodeIgniter\Model;

class VagaModel extends Model
{
    protected $table            = 'vagas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_empresa', 'titulo', 'descricao', 'salario', 'status'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'id_empresa' => 'permit_empty|integer',
        'titulo'     => 'required|min_length[5]|max_length[150]',
        'descricao'  => 'required',
        'salario'    => 'decimal',
        'status'     => 'required'
];
}