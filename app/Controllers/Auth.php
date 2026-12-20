<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attempt()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $email = is_string($email) ? strtolower(trim($email)) : '';
        $password = is_string($password) ? $password : '';
        $akun = (new UserModel())->where('email', $email)->first();

        if ($akun === null || ! password_verify($password, $akun['password'])) {
            return redirect()->to('login')->withInput()->with('gagal', 'Email atau password salah.');
        }

        session()->regenerate();
        session()->set([
            'user_id' => $akun['id'],
            'nama'    => $akun['nama'],
            'email'   => $akun['email'],
            'role'    => $akun['role'],
        ]);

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
            'email' => 'required|valid_email|is_unique[users.email]',
            'no_hp' => 'required|numeric',
            'alamat' => 'required',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];
        $pesan = [
            'nama' => ['min_length' => 'Nama minimal 3 karakter.'],
            'email' => ['is_unique' => 'Email sudah terdaftar.'],
            'password_confirm' => ['matches' => 'Konfirmasi password tidak cocok.'],
        ];

        if (! $this->validate($aturan, $pesan)) {
            return redirect()->to('daftar')->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $inserted = $userModel->insert([
            'nama'       => trim((string) $this->request->getPost('nama')),
            'email'      => strtolower(trim((string) $this->request->getPost('email'))),
            'no_hp'      => trim((string) $this->request->getPost('no_hp')),
            'alamat'     => trim((string) $this->request->getPost('alamat')),
            'password'   => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'       => 'anggota',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if ($inserted === false) {
            return redirect()->to('daftar')->withInput()->with('gagal', 'Akun gagal dibuat. Silakan coba lagi.');
        }

        return redirect()->to('login')->with('sukses', 'Registrasi berhasil. Silakan masuk.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/');
    }
}
