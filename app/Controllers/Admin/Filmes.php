<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FilmeModel;
use App\Models\CategoriaModel;

class Filmes extends BaseController
{
    public function index()
    {
        $filmeModel = new FilmeModel();
        $data['filmes'] = $filmeModel->getFilmesComCategoria();

        return view('admin/filmes/index', $data);
    }

    public function criar()
    {
        $categoriaModel = new CategoriaModel();

        if ($this->request->is('post')) {
            $filmeModel = new FilmeModel();
            $capaUrl    = $this->processarCapa();

            $dados = [
                'categoria_id'   => $this->request->getPost('categoria_id'),
                'titulo'         => $this->request->getPost('titulo'),
                'sinopse'        => $this->request->getPost('sinopse'),
                'ano_lancamento' => $this->request->getPost('ano_lancamento'),
                'diretor'        => $this->request->getPost('diretor'),
                'valor_diaria'   => $this->request->getPost('valor_diaria'),
                'estoque'        => $this->request->getPost('estoque'),
                'capa_url'       => $capaUrl,
            ];

            if ($filmeModel->insert($dados)) {
                return redirect()->to('admin/filmes')->with('msg', 'Filme cadastrado com sucesso!');
            }
        }

        $data['categorias'] = $categoriaModel->orderBy('nome', 'ASC')->findAll();
        return view('admin/filmes/form', $data);
    }

    public function editar($id = null)
    {
        $filmeModel     = new FilmeModel();
        $categoriaModel = new CategoriaModel();
        $filme          = $filmeModel->find($id);

        if (!$filme) {
            return redirect()->to('admin/filmes')->with('erro', 'Filme não encontrado.');
        }

        if ($this->request->is('post')) {
            $novaCapa = $this->processarCapa();

            $dados = [
                'categoria_id'   => $this->request->getPost('categoria_id'),
                'titulo'         => $this->request->getPost('titulo'),
                'sinopse'        => $this->request->getPost('sinopse'),
                'ano_lancamento' => $this->request->getPost('ano_lancamento'),
                'diretor'        => $this->request->getPost('diretor'),
                'valor_diaria'   => $this->request->getPost('valor_diaria'),
                'estoque'        => $this->request->getPost('estoque'),
                'capa_url'       => $novaCapa ?: $filme->capa_url,
            ];

            if ($filmeModel->update($id, $dados)) {
                return redirect()->to('admin/filmes')->with('msg', 'Filme atualizado com sucesso!');
            }
        }

        $data = [
            'filme'      => $filme,
            'categorias' => $categoriaModel->orderBy('nome', 'ASC')->findAll()
        ];

        return view('admin/filmes/form', $data);
    }

    public function excluir($id = null)
{
    $filmeModel   = new FilmeModel();
    $locacaoModel = new \App\Models\LocacaoModel();

    $temAtiva = $locacaoModel->where('filme_id', $id)
                             ->where('status !=', 'devolvida')
                             ->countAllResults();

    if ($temAtiva > 0) {
        return redirect()->to('admin/filmes')->with('erro', 'Não é possível excluir: este filme possui locações ativas no momento.');
    }

    $locacaoModel->where('filme_id', $id)->delete();

    if ($filmeModel->delete($id)) {
        return redirect()->to('admin/filmes')->with('msg', 'Filme excluído com sucesso!');
    }

    return redirect()->to('admin/filmes')->with('erro', 'Erro ao excluir o filme.');
}

    private function processarCapa(): ?string
    {
        $arquivo = $this->request->getFile('capa_arquivo');
        if ($arquivo && $arquivo->isValid() && !$arquivo->hasMoved()) {
            $novoNome = $arquivo->getRandomName();
            $arquivo->move(FCPATH . 'uploads/capas', $novoNome);
            return base_url('uploads/capas/' . $novoNome);
        }

        $urlDigitada = trim((string) $this->request->getPost('capa_url'));
        return $urlDigitada !== '' ? $urlDigitada : null;
    }
}