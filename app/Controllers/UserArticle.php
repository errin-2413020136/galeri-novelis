<?php

namespace App\Controllers;

use App\Libraries\UploadHelper;
use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class UserArticle extends BaseController
{
    public function index(): string
    {
        $userId       = (int) session()->get('user_id');
        $articleModel = new ArticleModel();

        return view('user/articles/index', [
            'title'    => 'Kelola Artikel Saya',
            'articles' => $articleModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function create(): string
    {
        return view('user/articles/form', [
            'title'   => 'Tambah Artikel Baru',
            'article' => null,
            'errors'  => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function store()
    {
        $rules = [
            'judul'    => 'required|min_length[5]|max_length[200]',
            'kategori' => 'required|min_length[3]|max_length[80]',
            'konten'   => 'required|min_length[20]',
        ];

        $file    = $this->request->getFile('gambar');
        $hasFile = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasFile) {
            $rules['gambar'] = 'uploaded[gambar]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/webp]|max_size[gambar,2048]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $judul    = trim((string) $this->request->getPost('judul'));
        $slug     = url_title($judul, '-', true) . '-' . substr(uniqid(), -5);
        $fileName = ($hasFile && $file->isValid()) ? UploadHelper::replaceImage($file, 'articles') : null;

        (new ArticleModel())->insert([
            'user_id'  => (int) session()->get('user_id'),
            'judul'    => $judul,
            'slug'     => $slug,
            'kategori' => trim((string) $this->request->getPost('kategori')),
            'konten'   => trim((string) $this->request->getPost('konten')),
            'gambar'   => $fileName,
        ]);

        return redirect()->to('/user/articles')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $article = $this->findOwnedOrFail($id);

        return view('user/articles/form', [
            'title'   => 'Edit Artikel',
            'article' => $article,
            'errors'  => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update(int $id)
    {
        $article = $this->findOwnedOrFail($id);

        $rules = [
            'judul'    => 'required|min_length[5]|max_length[200]',
            'kategori' => 'required|min_length[3]|max_length[80]',
            'konten'   => 'required|min_length[20]',
        ];

        $file    = $this->request->getFile('gambar');
        $hasFile = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasFile) {
            $rules['gambar'] = 'uploaded[gambar]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/webp]|max_size[gambar,2048]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $judul = trim((string) $this->request->getPost('judul'));
        $data  = [
            'judul'    => $judul,
            'kategori' => trim((string) $this->request->getPost('kategori')),
            'konten'   => trim((string) $this->request->getPost('konten')),
        ];

        if ($judul !== $article['judul']) {
            $data['slug'] = url_title($judul, '-', true) . '-' . substr(uniqid(), -5);
        }

        if ($hasFile && $file->isValid()) {
            $data['gambar'] = UploadHelper::replaceImage($file, 'articles', $article['gambar']);
        }

        (new ArticleModel())->update($id, $data);

        return redirect()->to('/user/articles')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $article = $this->findOwnedOrFail($id);
        UploadHelper::deleteImage($article['gambar'], 'articles');
        (new ArticleModel())->delete($id);

        return redirect()->to('/user/articles')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    private function findOwnedOrFail(int $id): array
    {
        $userId  = (int) session()->get('user_id');
        $article = (new ArticleModel())
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if ($article === null) {
            throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan atau bukan milik Anda.');
        }

        return $article;
    }
}
