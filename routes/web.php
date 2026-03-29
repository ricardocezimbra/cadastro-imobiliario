<?php

return [
    'GET /login'              => ['AuthController', 'loginForm'],
    'POST /login'             => ['AuthController', 'login'],
    'GET /logout'             => ['AuthController', 'logout'],

    'GET /'                   => ['DashboardController', 'index'],
    'GET /dashboard'          => ['DashboardController', 'index'],

    'GET /pessoas'            => ['PessoaController', 'index'],
    'GET /pessoas/create'     => ['PessoaController', 'create'],
    'POST /pessoas/store'     => ['PessoaController', 'store'],
    'GET /pessoas/edit'       => ['PessoaController', 'edit'],
    'POST /pessoas/update'    => ['PessoaController', 'update'],
    'POST /pessoas/delete'    => ['PessoaController', 'delete'],

    'GET /imoveis'            => ['ImovelController', 'index'],
    'GET /imoveis/create'     => ['ImovelController', 'create'],
    'POST /imoveis/store'     => ['ImovelController', 'store'],
    'GET /imoveis/edit'       => ['ImovelController', 'edit'],
    'POST /imoveis/update'    => ['ImovelController', 'update'],
    'POST /imoveis/delete'    => ['ImovelController', 'delete'],
];
