<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table            = 'articles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'user_id',
        'judul',
        'slug',
        'kategori',
        'konten',
        'gambar',
    ];

    /**
     * Ambil daftar artikel beserta nama penulisnya.
     */
    public function getArticles(?string $kategori = null, ?int $limit = null): array
    {
        $builder = $this->select('articles.*, users.nama AS penulis')
            ->join('users', 'users.id = articles.user_id', 'left')
            ->orderBy('articles.created_at', 'DESC');

        if ($kategori !== null && $kategori !== '') {
            $builder->where('articles.kategori', $kategori);
        }

        if ($limit !== null) {
            $builder->limit($limit);
        }

        return $builder->findAll();
    }

    /**
     * Ambil satu artikel berdasarkan slug beserta nama penulis.
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->select('articles.*, users.nama AS penulis')
            ->join('users', 'users.id = articles.user_id', 'left')
            ->where('articles.slug', $slug)
            ->first();
    }
}
