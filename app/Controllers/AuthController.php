<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->has('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', [
            'pageTitle' => 'Masuk',
            'email'     => '',
            'errors'    => [],
        ]);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email|max_length[100]',
            'password' => 'required',
        ];
        $messages = [
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Masukkan alamat email yang valid.',
                'max_length'  => 'Email maksimal 100 karakter.',
            ],
            'password' => [
                'required' => 'Kata sandi wajib diisi.',
            ],
        ];
        $email = strtolower(trim((string) $this->request->getPost('email')));

        if (! $this->validate($rules, $messages)) {
            return view('auth/login', [
                'pageTitle'  => 'Masuk',
                'email'      => $email,
                'validation' => $this->validator,
            ]);
        }

        $password = (string) $this->request->getPost('password');
        $user = (new UserModel())->where('email', $email)->first();

        if (! is_array($user) || ! password_verify($password, (string) $user['password'])) {
            return view('auth/login', [
                'pageTitle'  => 'Masuk',
                'email'      => $email,
                'loginError' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        session()->regenerate(true);
        session()->set([
            'user_id' => (int) $user['id'],
            'nama'    => $user['nama'],
            'email'   => $user['email'],
            'role'    => $user['role'],
        ]);

        return redirect()->to('/dashboard')
            ->with('success', 'Anda berhasil masuk.');
    }

    public function register()
    {
        if (session()->has('user_id')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/register', [
            'pageTitle' => 'Daftar Anggota',
            'formData'  => [
                'nama'  => '',
                'email' => '',
                'no_hp' => '',
            ],
            'errors' => [],
        ]);
    }

    public function store()
    {
        $rules = [
            'nama'            => 'required|max_length[100]',
            'email'           => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'no_hp'           => 'required|max_length[20]',
            'password'        => 'required|min_length[8]|max_length[255]',
            'password_confirm' => 'required|matches[password]',
        ];
        $messages = [
            'nama' => [
                'required'   => 'Nama wajib diisi.',
                'max_length' => 'Nama maksimal 100 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Masukkan alamat email yang valid.',
                'max_length'  => 'Email maksimal 100 karakter.',
                'is_unique'   => 'Email sudah terdaftar.',
            ],
            'no_hp' => [
                'required'   => 'Nomor HP wajib diisi.',
                'max_length' => 'Nomor HP maksimal 20 karakter.',
            ],
            'password' => [
                'required'   => 'Kata sandi wajib diisi.',
                'min_length' => 'Kata sandi minimal 8 karakter.',
                'max_length' => 'Kata sandi maksimal 255 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi kata sandi wajib diisi.',
                'matches'  => 'Konfirmasi kata sandi tidak sama.',
            ],
        ];
        $formData = [
            'nama'  => trim((string) $this->request->getPost('nama')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'no_hp' => trim((string) $this->request->getPost('no_hp')),
        ];

        if (! $this->validate($rules, $messages)) {
            return view('auth/register', [
                'pageTitle'  => 'Daftar Anggota',
                'formData'   => $formData,
                'validation' => $this->validator,
            ]);
        }

        $users = new UserModel();
        $created = $users->insert([
            'nama'     => $formData['nama'],
            'email'    => $formData['email'],
            'no_hp'    => $formData['no_hp'],
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'anggota',
        ]);

        if ($created === false) {
            $errors = $users->errors();
            $errors['form'] = 'Akun gagal disimpan. Periksa kembali data dan coba lagi.';

            return view('auth/register', [
                'pageTitle' => 'Daftar Anggota',
                'formData'  => $formData,
                'errors'    => $errors,
            ]);
        }

        return redirect()->to('/login')
            ->with('success', 'Pendaftaran berhasil. Silakan masuk dengan akun baru Anda.');
    }

    public function logout()
    {
        session()->remove(['user_id', 'nama', 'email', 'role']);
        session()->regenerate(true);

        return redirect()->to('/login')
            ->with('success', 'Anda berhasil keluar.');
    }
}
