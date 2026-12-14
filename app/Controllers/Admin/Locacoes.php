<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LocacaoModel;
use App\Models\FilmeModel;

class Locacoes extends BaseController
{
    public function index()
    {
        $locacaoModel = new LocacaoModel();
        $data['locacoes'] = $locacaoModel->getLocacoesComFilme();

        return view('admin/locacoes/index', $data);
    }

    public function devolver($id = null)
    {
        $locacaoModel = new LocacaoModel();
        $filmeModel   = new FilmeModel();
        $locacao      = $locacaoModel->find($id);

        if ($locacao && $locacao->status !== 'devolvida') {
            $locacaoModel->update($id, [
                'status'              => 'devolvida',
                'data_devolucao_real' => date('Y-m-d H:i:s'),
            ]);

            $filme = $filmeModel->find($locacao->filme_id);
            if ($filme) {
                $filmeModel->update($filme->id, ['estoque' => $filme->estoque + 1]);
            }

            return redirect()->to('admin/locacoes')->with('msg', 'Devolução confirmada e estoque atualizado!');
        }

        return redirect()->to('admin/locacoes');
    }
}