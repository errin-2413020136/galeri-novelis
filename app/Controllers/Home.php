<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\ContactModel;
use App\Models\GalleryModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    public function index(): string
    {
        $galleryModel = new GalleryModel();
        $articleModel = new ArticleModel();
        $userModel    = new UserModel();

        return view('guest/home', [
            'title'          => 'Dashboard Tamu',
            'totalNovelis'   => $galleryModel->countAllResults(),
            'totalArtikel'   => $articleModel->countAllResults(),
            'totalUser'      => $userModel->where('role', 'user')->countAllResults(),
            'latestNovelis'  => $galleryModel->getGalleries(null, null, 3),
            'latestArticles' => $articleModel->getArticles(null, 3),
        ]);
    }

    public function profil(): string
    {
        return view('guest/profil', [
            'title' => 'Profil Galeri Novelis',
        ]);
    }

    public function gallery(): string
    {
        $galleryModel = new GalleryModel();
        $articleModel = new ArticleModel();

        $keyword = trim((string) $this->request->getGet('q'));
        $negara  = trim((string) $this->request->getGet('negara'));

        return view('guest/gallery', [
            'title'     => 'Gallery Novelis Terkenal',
            'galleries' => $galleryModel->getGalleries($keyword, $negara),
            'countries' => $galleryModel->getCountries(),
            'articles'  => $articleModel->getArticles(null, 6),
            'keyword'   => $keyword,
            'negara'    => $negara,
        ]);
    }

    public function galleryDetail(int $id): string
    {
        $galleryModel = new GalleryModel();
        $novelis      = $galleryModel->findWithAuthor($id);

        if ($novelis === null) {
            throw PageNotFoundException::forPageNotFound('Data novelis tidak ditemukan.');
        }

        return view('guest/gallery_detail', [
            'title'   => $novelis['nama_novelis'],
            'novelis' => $novelis,
        ]);
    }

    public function artikelDetail(string $slug): string
    {
        $articleModel = new ArticleModel();
        $artikel      = $articleModel->findBySlug($slug);

        if ($artikel === null) {
            throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan.');
        }

        return view('guest/artikel_detail', [
            'title'   => $artikel['judul'],
            'artikel' => $artikel,
        ]);
    }

    public function contact(): string
    {
        return view('guest/contact', [
            'title'  => 'Contact Us',
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function submitContact()
    {
        $rules = [
            'nama'   => 'required|min_length[3]|max_length[100]',
            'email'  => 'required|valid_email|max_length[100]',
            'subjek' => 'required|min_length[3]|max_length[150]',
            'pesan'  => 'required|min_length[10]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $contactModel = new ContactModel();
        $contactModel->insert([
            'nama'   => $this->request->getPost('nama'),
            'email'  => $this->request->getPost('email'),
            'subjek' => $this->request->getPost('subjek'),
            'pesan'  => $this->request->getPost('pesan'),
        ]);

        return redirect()->to('/contact')
            ->with('success', 'Terima kasih! Pesan Anda berhasil dikirim dan tersimpan.');
    }
}
