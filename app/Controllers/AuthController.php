<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(session()->get('role') == 'admin' ? '/admin/dashboard' : '/penghuni/dashboard');
        }
        return view('auth/login');
    }

    // Menghasilkan Gambar Captcha Terdistorsi (PNG)
    public function captchaImage()
    {
        // Karakter acak (menghindari huruf O, I, 0, 1 agar tidak membingungkan)
        $karakter = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $kodeCaptcha = substr(str_shuffle($karakter), 0, 5);

        // Simpan kode ke session
        session()->set('captcha_kode', $kodeCaptcha);

        // Ukuran kanvas gambar (lebar 140px, tinggi 42px)
        $lebar  = 140;
        $tinggi = 42;
        $gambar = imagecreatetruecolor($lebar, $tinggi);

        // Warna latar, teks, dan garis gangguan
        $warnaLatar = imagecolorallocate($gambar, 240, 244, 248);
        $warnaTeks  = imagecolorallocate($gambar, 13, 110, 253);
        $warnaGaris = imagecolorallocate($gambar, 173, 181, 189);
        $warnaTitik = imagecolorallocate($gambar, 108, 117, 125);

        imagefilledrectangle($gambar, 0, 0, $lebar, $tinggi, $warnaLatar);

        // Tambahkan 6 garis acak sebagai distorsi
        for ($i = 0; $i < 6; $i++) {
            imageline($gambar, rand(0, $lebar), rand(0, $tinggi), rand(0, $lebar), rand(0, $tinggi), $warnaGaris);
        }

        // Tambahkan 80 titik bintik acak (noise)
        for ($i = 0; $i < 80; $i++) {
            imagesetpixel($gambar, rand(0, $lebar), rand(0, $tinggi), $warnaTitik);
        }

        // Tulis huruf satu per satu dengan posisi vertikal sedikit bergelombang
        for ($i = 0; $i < strlen($kodeCaptcha); $i++) {
            $x = 18 + ($i * 22);
            $y = rand(10, 18);
            imagestring($gambar, 5, $x, $y, $kodeCaptcha[$i], $warnaTeks);
        }

        // Outputkan sebagai gambar PNG langsung ke browser
        ob_start();
        imagepng($gambar);
        $imageData = ob_get_clean();
        imagedestroy($gambar);

        return $this->response
            ->setHeader('Content-Type', 'image/png')
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate')
            ->setBody($imageData);
    }

    public function loginProcess()
    {
        // 1. Validasi Captcha Gambar (tidak membedakan huruf besar/kecil)
        $inputCaptcha   = strtoupper(trim($this->request->getPost('captcha')));
        $sessionCaptcha = session()->get('captcha_kode');

        if (empty($inputCaptcha) || $inputCaptcha !== $sessionCaptcha) {
            return redirect()->back()->withInput()->with('error', 'Kode Captcha tidak sesuai, silakan coba lagi.');
        }

        // 2. Proses cek email & password
        $userModel = new UserModel();
        $email     = $this->request->getPost('email');
        $password  = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->remove('captcha_kode');

            session()->set([
                'user_id'    => $user['id'],
                'nama'       => $user['nama'],
                'email'      => $user['email'],
                'role'       => $user['role'],
                'isLoggedIn' => true,
            ]);

            return redirect()->to($user['role'] == 'admin' ? '/admin/dashboard' : '/penghuni/dashboard');
        }

        return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

        // Menampilkan halaman pendaftaran penghuni baru
    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(session()->get('role') == 'admin' ? '/admin/dashboard' : '/penghuni/dashboard');
        }

        $kamarModel = new \App\Models\KamarModel();
        $data = [
            'title'          => 'Daftar & Pesan Kamar - SIM-Kos Modern',
            'kamar_tersedia' => $kamarModel->where('status', 'Tersedia')->findAll(),
            'kamar_dipilih'  => $this->request->getGet('kamar') ?? '',
        ];

        return view('auth/register', $data);
    }

    // Memproses pendaftaran + aktivasi kamar + terbitkan tagihan + auto login
    public function registerProcess()
    {
        $db              = \Config\Database::connect();
        $userModel       = new UserModel();
        $kamarModel      = new \App\Models\KamarModel();
        $penyewaModel    = new \App\Models\PenyewaModel();
        $pembayaranModel = new \App\Models\PembayaranModel();

        $email           = $this->request->getPost('email');
        $password        = $this->request->getPost('password');
        $passwordConfirm = $this->request->getPost('password_confirm');
        $kamarId         = $this->request->getPost('kamar_id');

        // Validasi kecocokan password jika input password_confirm digunakan di form
        if ($passwordConfirm !== null && $password !== $passwordConfirm) {
            return redirect()->back()->withInput()->with('error', 'Konfirmasi password tidak cocok.');
        }

        // Cek apakah email sudah terdaftar
        if ($userModel->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Email sudah terdaftar, silakan gunakan email lain atau login.');
        }

        $kamar = $kamarModel->find($kamarId);
        if (!$kamar || $kamar['status'] !== 'Tersedia') {
            return redirect()->back()->withInput()->with('error', 'Maaf, kamar yang dipilih sudah tidak tersedia.');
        }

        $db->transStart();

        // 1. Simpan akun penghuni baru
        $nama   = $this->request->getPost('nama');
        $userId = $userModel->insert([
            'nama'     => $nama,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => 'penghuni',
        ]);

        // 2. Simpan data sewa (otomatis pakai tanggal hari ini jika tidak diisi di form)
        $penyewaId = $penyewaModel->insert([
            'user_id'       => $userId,
            'kamar_id'      => $kamarId,
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk') ?: date('Y-m-d'),
            'status_sewa'   => 'Aktif',
        ]);

        // 3. Ubah status kamar menjadi Terisi
        $kamarModel->update($kamarId, ['status' => 'Terisi']);

        // 4. Buat tagihan bulan pertama
        $pembayaranModel->insert([
            'penyewa_id'    => $penyewaId,
            'bulan_tagihan' => date('F Y'),
            'jumlah_bayar'  => $kamar['harga_bulanan'],
            'status_bayar'  => 'Belum Bayar',
        ]);

        $db->transComplete();

        // 5. Langsung buat session login dan arahkan ke Dashboard Penghuni
        session()->set([
            'user_id'    => $userId,
            'nama'       => $nama,
            'email'      => $email,
            'role'       => 'penghuni',
            'isLoggedIn' => true,
        ]);

        return redirect()->to('/penghuni/dashboard')->with('pesan', 'Pendaftaran berhasil! Silakan selesaikan pembayaran sewa bulan pertama Anda.');
    }

}
