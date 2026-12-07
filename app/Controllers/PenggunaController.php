<?php

namespace App\Controllers;

use App\Models\UserModel;

class PenggunaController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Pengguna',
            'users' => $this->userModel->findAll(),
        ];

        return view('admin/pengguna/index', $data);
    }

    public function ubahRole($id)
    {
        $roleBaru = $this->request->getPost('role');

        // 1. Whitelist role: hanya izinkan 'admin' atau 'penghuni'
        if (!in_array($roleBaru, ['admin', 'penghuni'], true)) {
            return redirect()->back()->with('error', 'Role yang dipilih tidak valid.');
        }

        // 2. Pengaman: admin tidak boleh mengubah role dirinya sendiri
        if ((int) $id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $this->userModel->update($id, ['role' => $roleBaru]);

        return redirect()->to('/admin/pengguna')->with('pesan', 'Role pengguna berhasil diperbarui.');
    }

    public function store()
    {
        $rules = [
            'nama'     => 'required|min_length[3]',
            'email'    => [
                'rules'  => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'is_unique' => 'Email sudah dipakai akun lain.'
                ]
            ],
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,penghuni]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', $this->validator->listErrors());
        }

        $this->userModel->save([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role'),
        ]);

        return redirect()->to('/admin/pengguna')->with('pesan', 'Pengguna baru berhasil ditambahkan.');
    }

    public function delete($id)
    {
        // Pengaman: admin tidak boleh menghapus akun dirinya sendiri
        if ((int) $id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $this->userModel->delete($id);

        return redirect()->to('/admin/pengguna')->with('pesan', 'Akun pengguna berhasil dihapus.');
    }
}
