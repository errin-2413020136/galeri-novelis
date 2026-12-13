<?php

namespace App\Controllers;

use App\Libraries\UploadHelper;
use App\Models\GalleryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class UserGallery extends BaseController
{
    public function index(): string
    {
        $userId       = (int) session()->get('user_id');
        $galleryModel = new GalleryModel();

        return view('user/gallery/index', [
            'title'     => 'Kelola Galeri Novelis',
            'galleries' => $galleryModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function create(): string
    {
        return view('user/gallery/form', [
            'title'  => 'Tambah Galeri Novelis',
            'item'   => null,
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_novelis'   => 'required|min_length[3]|max_length[150]',
            'negara'         => 'required|min_length[2]|max_length[100]',
            'karya_terkenal' => 'required|min_length[2]|max_length[255]',
            'biografi'       => 'required|min_length[15]',
            'gambar'         => 'uploaded[gambar]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png,image/webp]|max_size[gambar,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $file     = $this->request->getFile('gambar');
        $fileName = UploadHelper::replaceImage($file, 'galleries', null, 'default-novelis.png');

        $galleryModel = new GalleryModel();
        $galleryModel->insert([
            'user_id'        => (int) session()->get('user_id'),
            'nama_novelis'   => trim((string) $this->request->getPost('nama_novelis')),
            'negara'         => trim((string) $this->request->getPost('negara')),
            'karya_terkenal' => trim((string) $this->request->getPost('karya_terkenal')),
            'biografi'       => trim((string) $this->request->getPost('biografi')),
            'gambar'         => $fileName,
        ]);

        return redirect()->to('/user/gallery')
            ->with('success', 'Data galeri novelis berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $item = $this->findOwnedOrFail($id);

        return view('user/gallery/form', [
            'title'  => 'Edit Galeri Novelis',
            'item'   => $item,
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update(int $id)
    {
        $item = $this->findOwnedOrFail($id);

        $rules = [
            'nama_novelis'   => 'required|min_length[3]|max_length[150]',
            'negara'         => 'required|min_length[2]|max_length[100]',
            'karya_terkenal' => 'required|min_length[2]|max_length[255]',
            'biografi'       => 'required|min_length[15]',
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

        $data = [
            'nama_novelis'   => trim((string) $this->request->getPost('nama_novelis')),
            'negara'         => trim((string) $this->request->getPost('negara')),
            'karya_terkenal' => trim((string) $this->request->getPost('karya_terkenal')),
            'biografi'       => trim((string) $this->request->getPost('biografi')),
        ];

        if ($hasFile && $file->isValid()) {
            $data['gambar'] = UploadHelper::replaceImage($file, 'galleries', $item['gambar'], 'default-novelis.png');
        }

        (new GalleryModel())->update($id, $data);

        return redirect()->to('/user/gallery')
            ->with('success', 'Data galeri novelis berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $item = $this->findOwnedOrFail($id);
        UploadHelper::deleteImage($item['gambar'], 'galleries', 'default-novelis.png');
        (new GalleryModel())->delete($id);

        return redirect()->to('/user/gallery')
            ->with('success', 'Data galeri novelis berhasil dihapus.');
    }

    private function findOwnedOrFail(int $id): array
    {
        $userId = (int) session()->get('user_id');
        $item   = (new GalleryModel())
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if ($item === null) {
            throw PageNotFoundException::forPageNotFound('Data galeri tidak ditemukan atau bukan milik Anda.');
        }

        return $item;
    }
}
