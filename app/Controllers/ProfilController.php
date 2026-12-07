<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfilController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Menampilkan halaman pengaturan profil
    public function index()
    {
        $userId = session()->get('user_id');
        $user   = $this->userModel->find($userId);

        $data = [
            'title' => 'Pengaturan Profil & Password',
            'user'  => $user,
        ];

        return view('profil/index', $data);
    }

    // Memproses pembaruan nama dan email
    public function updateProfil()
    {
        $userId = session()->get('user_id');

        $rules = [
            'nama'  => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id,{$userId}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $namaBaru  = $this->request->getPost('nama');
        $emailBaru = $this->request->getPost('email');

        $this->userModel->update($userId, [
            'nama'  => $namaBaru,
            'email' => $emailBaru,
        ]);

        // Perbarui data di session agar navbar langsung berubah
        session()->set([
            'nama'  => $namaBaru,
            'email' => $emailBaru,
        ]);

        return redirect()->to('/profil')->with('pesan', 'Informasi profil berhasil diperbarui.');
    }

    // Memproses perubahan kata sandi
    public function updatePassword()
    {
        $userId = session()->get('user_id');
        $user   = $this->userModel->find($userId);

        $rules = [
            'password_lama' => 'required',
            'password_baru' => 'required|min_length[6]',
            'konfirmasi_password' => 'matches[password_baru]',
        ];

        $errors = [
            'password_baru' => ['min_length' => 'Kata sandi baru minimal 6 karakter.'],
            'konfirmasi_password' => ['matches' => 'Konfirmasi kata sandi baru tidak cocok.'],
        ];

        if (!$this->validate($rules, $errors)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        // Cek apakah password lama sesuai
        if (!password_verify($this->request->getPost('password_lama'), $user['password'])) {
            return redirect()->back()->with('error', 'Kata sandi lama yang Anda masukkan salah.');
        }

        $this->userModel->update($userId, [
            'password' => password_hash($this->request->getPost('password_baru'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/profil')->with('pesan', 'Kata sandi berhasil diubah.');
    }
}
