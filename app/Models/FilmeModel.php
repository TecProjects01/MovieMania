<?php

namespace App\Models;

use CodeIgniter\Model;

class FilmeModel extends Model
{
    protected $table            = 'filmes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $allowedFields    = [
        'categoria_id',
        'titulo',
        'sinopse',
        'ano_lancamento',
        'diretor',
        'valor_diaria',
        'estoque',
        'capa_url'
    ];

    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function getFilmesComCategoria($categoriaId = null)
    {
        $builder =$this->select('filmes.*, categorias.nome as categoria_nome')
                        ->join('categorias', 'categorias.id = filmes.categoria_id')
                        ->orderBy('filmes.id', 'DESC');

        if ($categoriaId) {
            $builder->where('filmes.categoria_id',$categoriaId);
        }

        return $builder->findAll();
    }

    public function getFilmeComCategoria($id)
    {
        return $this->select('filmes.*, categorias.nome as categoria_nome')
                    ->join('categorias', 'categorias.id = filmes.categoria_id')
                    ->where('filmes.id', $id)
                    ->first();
    }
}