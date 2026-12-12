<?php

namespace App\Models;

use CodeIgniter\Model;

class CandidatoModel extends Model
{
    protected $table            = 'candidatos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nome', 'email', 'telefone', 'id_usuario'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'nome'     => 'required|min_length[3]',
        'email'    => 'required',
        'telefone' => 'required'
    ];
}