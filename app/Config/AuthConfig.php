<?php

namespace Config;

use CI4Auth\Config\BaseAuthConfig;

class AuthConfig extends BaseAuthConfig
{
    public string $authModel = 'App\Models\UsuarioModel';
    public string $findUserMethod = 'getUsuario';
    public string $passwordField = 'senha';
    public string $sessionAuthCheckKey = 'islogged';

    public array $sessionData = [
        'islogged' => true,
        'nome'     => 'user.nome',
    ];

    public string $notAuthenticatedRedirect = 'login';
}