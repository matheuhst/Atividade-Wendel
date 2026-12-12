<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['nome', 'usuario', 'senha', 'tipo'];

    protected $beforeInsert = ['hashSenha'];

    protected function hashSenha(array $data)
    {
        $data['data']['senha'] = password_hash(
            $data['data']['senha'],
            PASSWORD_DEFAULT
        );

        return $data;
    }

    public function getUsuario($usuario)
    {
        return $this->where('usuario', $usuario)->first();
    }
}