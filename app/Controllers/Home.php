<?php

namespace App\Controllers;

use App\Models\FilmeModel;
use App\Models\CategoriaModel;
use App\Models\LocacaoModel;

class Home extends BaseController
{
    public function index(): string
    {
        $filmeModel     = new FilmeModel();
        $categoriaModel = new CategoriaModel();

        $categoriaId = $this->request->getGet('categoria');

        $data = [
            'filmes'          => $filmeModel->getFilmesComCategoria($categoriaId),
            'categorias'      => $categoriaModel->orderBy('nome', 'ASC')->findAll(),
            'categoria_atual' => $categoriaId
        ];

        return view('publico/home', $data);
    }

    public function detalhes($id = null)
    {
        $filmeModel = new FilmeModel();
        $filme      = $filmeModel->getFilmeComCategoria($id);

        if (!$filme) {
            return redirect()->to('/')->with('msg', 'Filme não encontrado.');
        }

        return view('publico/detalhes', ['filme' => $filme]);
    }

    public function alugar($id = null)
    {
        $filmeModel   = new FilmeModel();
        $locacaoModel = new LocacaoModel();

        $filme = $filmeModel->find($id);

        if (!$filme || $filme->estoque < 1) {
            return redirect()->back()->with('erro', 'Desculpe, este filme está indisponível no estoque.');
        }

        $dataLocacao  = date('Y-m-d H:i:s');
        $dataPrevista = $this->request->getPost('data_prevista_devolucao') . ' 18:00:00';

        $inicio     = new \DateTime(date('Y-m-d'));
        $fim        = new \DateTime($this->request->getPost('data_prevista_devolucao'));
        $dias       = max(1, (int) $inicio->diff($fim)->days);
        $valorTotal = $dias * (float) $filme->valor_diaria;

        $dados = [
            'filme_id'                => $filme->id,
            'cliente_nome'            => $this->request->getPost('cliente_nome'),
            'cliente_telefone'        => $this->request->getPost('cliente_telefone'),
            'data_locacao'            => $dataLocacao,
            'data_prevista_devolucao' => $dataPrevista,
            'valor_total'             => $valorTotal,
            'status'                  => 'ativa',
        ];

        if ($locacaoModel->insert($dados)) {
            $filmeModel->update($filme->id, ['estoque' => $filme->estoque - 1]);

            return redirect()->to('filme/' . $filme->id)
                             ->with('msg', 'Locação solicitada com sucesso! Valor total: R$ ' . number_format($valorTotal, 2, ',', '.') . ' (' . $dias . ' diária(s)).');
        }

        return redirect()->back()->with('erro', 'Não foi possível registrar sua locação. Tente novamente.');
    }
}