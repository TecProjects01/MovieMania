<?php

namespace App\Models;

use CodeIgniter\Model;

class LocacaoModel extends Model
{
    protected $table            = 'locacoes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $allowedFields    = [
        'filme_id',
        'cliente_nome',
        'cliente_telefone',
        'data_locacao',
        'data_prevista_devolucao',
        'data_devolucao_real',
        'valor_total',
        'status'
    ];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function getLocacoesComFilme()
    {
        return $this->select('locacoes.*, filmes.titulo as filme_titulo')
                    ->join('filmes', 'filmes.id = locacoes.filme_id')
                    ->orderBy('locacoes.id', 'DESC')
                    ->findAll();
    }
}