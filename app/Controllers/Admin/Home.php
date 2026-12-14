<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FilmeModel;
use App\Models\CategoriaModel;
use App\Models\LocacaoModel;

class Home extends BaseController
{
    public function index()
    {
        $filmeModel     = new FilmeModel();
        $categoriaModel = new CategoriaModel();
        $locacaoModel   = new LocacaoModel();

        $data = [
            'total_filmes'     => $filmeModel->countAll(),
            'total_categorias' => $categoriaModel->countAll(),
            'locacoes_ativas'  => $locacaoModel->where('status', 'ativa')->countAllResults(),
        ];

        return view('admin/home', $data);
    }
}