<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;

class Categorias extends BaseController
{
    public function index()
    {
        $categoriaModel = new CategoriaModel();
        $data['categorias'] = $categoriaModel->orderBy('nome', 'ASC')->findAll();

        return view('admin/categorias/index', $data);
    }

    public function criar()
    {
        if ($this->request->is('post')) {
            $categoriaModel = new CategoriaModel();
            $dados = [
                'nome'      => $this->request->getPost('nome'),
                'descricao' => $this->request->getPost('descricao'),
            ];

            if ($categoriaModel->insert($dados)) {
                return redirect()->to('admin/categorias')->with('msg', 'Categoria cadastrada com sucesso!');
            }
        }

        return view('admin/categorias/form');
    }

    public function editar($id = null)
    {
        $categoriaModel = new CategoriaModel();
        $categoria = $categoriaModel->find($id);

        if (!$categoria) {
            return redirect()->to('admin/categorias')->with('erro', 'Categoria não encontrada.');
        }

        if ($this->request->is('post')) {
            $dados = [
                'nome'      => $this->request->getPost('nome'),
                'descricao' => $this->request->getPost('descricao'),
            ];

            if ($categoriaModel->update($id, $dados)) {
                return redirect()->to('admin/categorias')->with('msg', 'Categoria atualizada com sucesso!');
            }
        }

        return view('admin/categorias/form', ['categoria' => $categoria]);
    }

    public function excluir($id = null)
    {
        $categoriaModel = new CategoriaModel();

        try {
            $categoriaModel->delete($id);
            return redirect()->to('admin/categorias')->with('msg', 'Categoria excluída com sucesso!');
        } catch (\Throwable $e) {
            return redirect()->to('admin/categorias')->with('erro', 'Não é possível excluir: existem filmes vinculados a esta categoria.');
        }
    }
}