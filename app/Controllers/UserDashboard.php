<?php

namespace App\Controllers;

use App\Libraries\UploadHelper;
use App\Models\ArticleModel;
use App\Models\GalleryModel;
use App\Models\UserModel;

class UserDashboard extends BaseController
{
    public function index(): string
    {
        $userId       = (int) session()->get('user_id');
        $userModel    = new UserModel();
        $galleryModel = new GalleryModel();
        $articleModel = new ArticleModel();

        $user = $userModel->find($userId);

        return view('user/dashboard', [
            'title'         => 'Dashboard User',
            'user'          => $user,
            'totalGaleri'   => $galleryModel->where('user_id', $userId)->countAllResults(),
            'totalArtikel'  => $articleModel->where('user_id', $userId)->countAllResults(),
            'recentGaleri'  => $galleryModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll(5),
            'recentArtikel' => $articleModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll(5),
        ]);
    }

    public function profile(): string
    {
        $userId    = (int) session()->get('user_id');
        $userModel = new UserModel();

        return view('user/profile', [
            'title'  => 'Edit Profil',
            'user'   => $userModel->find($userId),
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function updateProfile()
    {
        $userId    = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        if ($user === null) {
            return redirect()->to('/logout');
        }

        $rules = [
            'nama'   => 'required|min_length[3]|max_length[100]',
            'npm'    => "required|numeric|min_length[6]|max_length[20]|is_unique[users.npm,id,{$userId}]",
            'alamat' => 'required|min_length[5]',
            'telp'   => 'required|regex_match[/^(\+62|62|0)[0-9]{8,14}$/]',
            'email'  => "required|valid_email|regex_match[/^[^@\s]+@[^@\s]+\.[^@\s]+$/]|max_length[100]|is_unique[users.email,id,{$userId}]",
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $rules['password']         = 'min_length[6]|max_length[100]';
            $rules['password_confirm'] = 'required|matches[password]';
        }

        $photoFile = $this->request->getFile('photo');
        $hasPhoto  = $photoFile !== null && $photoFile->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasPhoto) {
            $rules['photo'] = 'uploaded[photo]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png,image/webp]|max_size[photo,2048]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'nama'   => trim((string) $this->request->getPost('nama')),
            'npm'    => trim((string) $this->request->getPost('npm')),
            'alamat' => trim((string) $this->request->getPost('alamat')),
            'telp'   => trim((string) $this->request->getPost('telp')),
            'email'  => strtolower(trim((string) $this->request->getPost('email'))),
        ];

        if ($newPassword !== '') {
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        if ($hasPhoto && $photoFile->isValid()) {
            $updateData['photo'] = UploadHelper::replaceImage($photoFile, 'profiles', $user['photo'], 'default.png');
        }

        $userModel->update($userId, $updateData);

        session()->set([
            'nama'  => $updateData['nama'],
            'email' => $updateData['email'],
            'photo' => $updateData['photo'] ?? $user['photo'],
        ]);

        return redirect()->to('/user/profile')
            ->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
