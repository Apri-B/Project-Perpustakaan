<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attempt()
    {
        $akun = [
            'admin@perpus.test' => ['user_id' => 1, 'nama' => 'Admin Demo', 'role' => 'admin'],
            'anggota@perpus.test' => ['user_id' => 2, 'nama' => 'Anggota Demo', 'role' => 'anggota'],
        ];
        $email = (string) $this->request->getPost('email');

        if (! isset($akun[$email]) || $this->request->getPost('password') !== 'password') {
            return redirect()->to('login')->withInput()->with('gagal', 'Email atau password salah.');
        }

        session()->regenerate();
        session()->set($akun[$email]);

        return redirect()->to('/');
    }

    public function daftar()
    {
        return view('auth/register');
    }

    public function simpan()
    {
        $aturan = [
            'nama' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'no_hp' => 'required|numeric',
            'alamat' => 'required',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];
        $pesan = [
            'nama' => ['min_length' => 'Nama minimal 3 karakter.'],
            'password_confirm' => ['matches' => 'Konfirmasi password tidak cocok.'],
        ];

        if (! $this->validate($aturan, $pesan)) {
            return redirect()->to('daftar')->withInput()->with('errors', $this->validator->getErrors());
        }

        return redirect()->to('login')->with('sukses', 'Registrasi berhasil. Silakan masuk.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/');
    }
}
