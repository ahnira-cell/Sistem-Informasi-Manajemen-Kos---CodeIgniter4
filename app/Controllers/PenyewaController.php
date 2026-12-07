<?php

namespace App\Controllers;

use App\Models\PenyewaModel;
use App\Models\KamarModel;
use App\Models\UserModel;
use App\Models\PembayaranModel;

class PenyewaController extends BaseController
{
    protected $penyewaModel;
    protected $kamarModel;

    public function __construct()
    {
        $this->penyewaModel = new PenyewaModel();
        $this->kamarModel   = new KamarModel();
    }

    // READ: Menampilkan daftar penyewa, kamar kosong, & akun penghuni yang belum punya kamar
    public function index()
    {
        $db = \Config\Database::connect();

        // Ambil user dengan role 'penghuni' yang belum berstatus 'Aktif' di tabel penyewa
        $akunTersedia = $db->table('users')
            ->where('role', 'penghuni')
            ->whereNotIn('id', function ($builder) {
                return $builder->select('user_id')->from('penyewa')->where('status_sewa', 'Aktif');
            })
            ->get()
            ->getResultArray();

        $data = [
            'title'          => 'Manajemen Data Penyewa',
            'penyewa'        => $this->penyewaModel->getPenyewaLengkap(),
            'kamar_tersedia' => $this->kamarModel->where('status', 'Tersedia')->findAll(),
            'akun_tersedia'  => $akunTersedia,
        ];

        return view('admin/penyewa/index', $data);
    }

    // CREATE: Tempatkan akun terdaftar ATAU buat akun baru + aktifkan sewa
    public function store()
    {
        $userIdPilihan = $this->request->getPost('user_id');

        if (!empty($userIdPilihan)) {
            // Mode 1: Menggunakan akun penghuni lama yang sudah terdaftar
            $rules = [
                'user_id'       => 'required|numeric',
                'kamar_id'      => 'required|numeric',
                'tanggal_masuk' => 'required|valid_date'
            ];
        } else {
            // Mode 2: Membuat akun penghuni baru
            $rules = [
                'nama'          => 'required|min_length[3]|max_length[100]',
                'email'         => [
                    'rules'  => 'required|valid_email|is_unique[users.email]',
                    'errors' => [
                        'valid_email' => 'Format alamat email tidak valid.',
                        'is_unique'   => 'Email ini sudah terdaftar! Gunakan email lain untuk penghuni baru.'
                    ]
                ],
                'password'      => [
                    'rules'  => 'required|min_length[6]',
                    'errors' => [
                        'min_length' => 'Password minimal harus terdiri dari 6 karakter.'
                    ]
                ],
                'kamar_id'      => 'required|numeric',
                'tanggal_masuk' => 'required|valid_date'
            ];
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }

        $kamarId = $this->request->getPost('kamar_id');
        $kamar   = $this->kamarModel->find($kamarId);

        // Pastikan kamar ada dan statusnya masih Tersedia
        if (!$kamar || $kamar['status'] !== 'Tersedia') {
            return redirect()->back()->with('error', 'Kamar yang dipilih sudah terisi atau tidak tersedia.');
        }

        $db              = \Config\Database::connect();
        $userModel       = new UserModel();
        $pembayaranModel = new PembayaranModel();

        $db->transStart();

        // 1. Tentukan User ID (pakai akun lama atau buat akun baru)
        if (!empty($userIdPilihan)) {
            $userId = $userIdPilihan;
        } else {
            $userId = $userModel->insert([
                'nama'     => $this->request->getPost('nama'),
                'email'    => $this->request->getPost('email'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'role'     => 'penghuni'
            ]);
        }

        // 2. Simpan data kontrak sewa
        $penyewaId = $this->penyewaModel->insert([
            'user_id'       => $userId,
            'kamar_id'      => $kamarId,
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
            'status_sewa'   => 'Aktif'
        ]);

        // 3. Ubah status kamar menjadi Terisi
        $this->kamarModel->update($kamarId, ['status' => 'Terisi']);

        // 4. Terbitkan tagihan bulan pertama otomatis
        $pembayaranModel->insert([
            'penyewa_id'    => $penyewaId,
            'bulan_tagihan' => date('F Y'),
            'jumlah_bayar'  => $kamar['harga_bulanan'],
            'status_bayar'  => 'Belum Bayar'
        ]);

        $db->transComplete();

        return redirect()->to('/admin/penyewa')->with('pesan', 'Penghuni berhasil didaftarkan dan tagihan pertama telah dibuat.');
    }

    // UPDATE: Checkout / Akhiri sewa kamar
    public function checkout($id)
    {
        $penyewa = $this->penyewaModel->find($id);
        if ($penyewa) {
            $this->penyewaModel->update($id, ['status_sewa' => 'Selesai']);
            $this->kamarModel->update($penyewa['kamar_id'], ['status' => 'Tersedia']);
        }

        return redirect()->to('/admin/penyewa')->with('pesan', 'Status sewa telah diakhiri dan kamar kembali tersedia.');
    }
}
