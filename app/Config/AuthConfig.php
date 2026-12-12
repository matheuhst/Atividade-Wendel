<?php

namespace Config;

use CI4Auth\Config\BaseAuthConfig;

class AuthConfig extends BaseAuthConfig
{
    public string $authModel = 'App\Models\UsuarioModel';

    public string $findUserMethod = 'getUsuario';

    public string $passwordField = 'senha';

    public string $sessionAuthCheckKey = 'islogged';

    public bool $enableRoles = true;

    public string $roleKey = 'tipo';

    public array $sessionData = [
        'islogged' => true,
        'id' => 'user.id',
        'nome' => 'user.nome',
        'tipo' => 'user.tipo'
    ];

    public string $notAuthenticatedRedirect = 'login';

    public string $notAuthorizedRedirect = 'login';
}