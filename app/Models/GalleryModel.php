<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryModel extends Model
{
    protected $table            = 'galleries';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'user_id',
        'nama_novelis',
        'negara',
        'karya_terkenal',
        'biografi',
        'gambar',
    ];

    /**
     * Ambil daftar galeri novelis beserta nama pengunggahnya.
     */
    public function getGalleries(?string $keyword = null, ?string $negara = null, ?int $limit = null): array
    {
        $builder = $this->select('galleries.*, users.nama AS pengunggah')
            ->join('users', 'users.id = galleries.user_id', 'left')
            ->orderBy('galleries.created_at', 'DESC');

        if ($keyword !== null && $keyword !== '') {
            $builder->groupStart()
                ->like('galleries.nama_novelis', $keyword)
                ->orLike('galleries.karya_terkenal', $keyword)
                ->orLike('galleries.biografi', $keyword)
                ->groupEnd();
        }

        if ($negara !== null && $negara !== '') {
            $builder->where('galleries.negara', $negara);
        }

        if ($limit !== null) {
            $builder->limit($limit);
        }

        return $builder->findAll();
    }

    /**
     * Ambil satu data galeri berdasarkan ID beserta nama pengunggah.
     */
    public function findWithAuthor(int $id): ?array
    {
        return $this->select('galleries.*, users.nama AS pengunggah')
            ->join('users', 'users.id = galleries.user_id', 'left')
            ->where('galleries.id', $id)
            ->first();
    }

    /**
     * Daftar negara unik untuk dropdown filter galeri.
     */
    public function getCountries(): array
    {
        return $this->select('negara')
            ->distinct()
            ->orderBy('negara', 'ASC')
            ->findAll();
    }
}
