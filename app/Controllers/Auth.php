<?php

namespace App\Controllers;

use App\Libraries\CaptchaGenerator;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function captcha()
    {
        $generator = new CaptchaGenerator();
        $code      = $generator->generateCode(5);
        session()->set('captcha_code', $code);

        $png = $generator->renderPng($code);

        return $this->response
            ->setHeader('Content-Type', 'image/png')
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setBody($png);
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }

        return view('auth/register', [
            'title'  => 'Register Anggota',
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function attemptRegister()
    {
        $rules = [
            'nama' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama lengkap wajib diisi.',
                    'min_length' => 'Nama minimal 3 karakter.',
                ],
            ],
            'npm' => [
                'rules'  => 'required|numeric|min_length[6]|max_length[20]|is_unique[users.npm]',
                'errors' => [
                    'required'   => 'NPM wajib diisi.',
                    'numeric'    => 'NPM hanya boleh berisi angka.',
                    'min_length' => 'NPM minimal 6 digit.',
                    'is_unique'  => 'NPM ini sudah terdaftar.',
                ],
            ],
            'alamat' => [
                'rules'  => 'required|min_length[5]',
                'errors' => [
                    'required'   => 'Alamat wajib diisi.',
                    'min_length' => 'Alamat minimal 5 karakter.',
                ],
            ],
            'telp' => [
                'rules'  => 'required|regex_match[/^(\+62|62|0)[0-9]{8,14}$/]',
                'errors' => [
                    'required'    => 'Nomor telepon wajib diisi.',
                    'regex_match' => 'Format nomor telepon tidak valid (contoh: 081234567890 atau 6281234567890).',
                ],
            ],
            'email' => [
                'rules'  => 'required|valid_email|regex_match[/^[^@\s]+@[^@\s]+\.[^@\s]+$/]|max_length[100]|is_unique[users.email]',
                'errors' => [
                    'required'    => 'Email wajib diisi.',
                    'valid_email' => 'Format email harus berupa xxx@xxx.xxx.',
                    'regex_match' => 'Format email harus berupa xxx@xxx.xxx.',
                    'is_unique'   => 'Email ini sudah digunakan.',
                ],
            ],
            'password' => [
                'rules'  => 'required|min_length[6]|max_length[100]',
                'errors' => [
                    'required'   => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 6 karakter.',
                ],
            ],
            'password_confirm' => [
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi.',
                    'matches'  => 'Konfirmasi password tidak sama dengan password pertama.',
                ],
            ],
            'captcha' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Kode captcha wajib diisi.',
                ],
            ],
            'photo' => [
                'rules'  => 'uploaded[photo]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png,image/webp]|max_size[photo,2048]',
                'errors' => [
                    'uploaded' => 'Foto profil wajib diunggah.',
                    'is_image' => 'File yang diunggah harus berupa gambar.',
                    'mime_in'  => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
                    'max_size' => 'Ukuran foto maksimal 2 MB (2048 KB).',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Validasi Captcha (case-insensitive)
        $inputCaptcha   = strtoupper(trim((string) $this->request->getPost('captcha')));
        $sessionCaptcha = strtoupper((string) session()->get('captcha_code'));
        session()->remove('captcha_code');

        if ($sessionCaptcha === '' || $inputCaptcha !== $sessionCaptcha) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kode captcha salah atau sudah kedaluwarsa. Silakan coba lagi.');
        }

        // Upload foto ke public/uploads/profiles/
        $photoFile = $this->request->getFile('photo');
        $photoName = $photoFile->getRandomName();
        $photoFile->move(FCPATH . 'uploads/profiles', $photoName);

        $userModel = new UserModel();
        $userModel->insert([
            'nama'     => trim((string) $this->request->getPost('nama')),
            'npm'      => trim((string) $this->request->getPost('npm')),
            'alamat'   => trim((string) $this->request->getPost('alamat')),
            'telp'     => trim((string) $this->request->getPost('telp')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'photo'    => $photoName,
            'role'     => 'user',
        ]);

        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil! Silakan login menggunakan email dan password Anda.');
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }

        return view('auth/login', [
            'title'  => 'Login',
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->where('email', $email)->first();

        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email atau password salah.');
        }

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $user['id'],
            'nama'       => $user['nama'],
            'email'      => $user['email'],
            'photo'      => $user['photo'],
            'role'       => $user['role'],
        ]);

        return $this->redirectByRole($user['role'])
            ->with('success', 'Selamat datang kembali, ' . $user['nama'] . '!');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'Anda telah berhasil logout.');
    }

    private function redirectByRole(?string $role)
    {
        if ($role === 'admin') {
            return redirect()->to('/admin/dashboard');
        }

        return redirect()->to('/user/dashboard');
    }
}
