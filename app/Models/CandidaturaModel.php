<?php

namespace App\Models;
use CodeIgniter\Model;
class CandidaturaModel extends Model
{
    protected $table            = 'candidaturas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_candidato', 'id_vaga', 'data', 'status'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'id_candidato' => 'required',
        'id_vaga'      => 'required',
        'data'         => 'required',
        'status'       => 'required'
    ];
}