<?php

namespace Config;

use CI4Auth\Config\BaseAuthConfig;

/**
 * AuthConfig Configuration Template
 *
 * This class serves as a template configuration for CI4Auth.
 * It is published to APPPATH\Config\AuthConfig.php where the actual application
 * overrides can be made by uncommenting properties.
 */
class AuthConfig extends BaseAuthConfig
{
    public string $authModel = 'App\Models\UsuarioModel';
    public string $findUserMethod = 'getUsuario';
    public string $passwordField = 'senha';
    public string $sessionAuthCheckKey = 'islogged';
    // public bool $enableRoles = false;
    // public string $roleKey = ''; // e.g. 'role' or 'profile'
    public array $sessionData = [
        'islogged'    => true,
        'nome'        => 'user.nome',
        //'role'        => 'user.role' // Don't forget to set the role case $enableRoles is true
    ];
    // public bool $destroySessionOnLogout = false;
    public string $notAuthenticatedRedirect = 'login';
    // public string $notAuthorizedRedirect = 'login';
}
