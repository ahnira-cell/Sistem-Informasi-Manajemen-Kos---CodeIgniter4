<?php

namespace App\Controllers;

use App\Models\KamarModel;

class KamarController extends BaseController
{
    protected $kamarModel;

    public function __construct()
    {
        $this->kamarModel = new KamarModel();
    }

    public function index()
    {
        return view('admin/kamar/index', [
            'title' => 'Daftar Kamar Kos',
            'kamar' => $this->kamarModel->findAll()
        ]);
    }

    // CREATE dengan Validasi
    public function store()
    {
        $rules = [
            'nomor_kamar'   => [
                'rules'  => 'required|is_unique[kamar.nomor_kamar]|max_length[20]',
                'errors' => [
                    'required'  => 'Nomor kamar wajib diisi.',
                    'is_unique' => 'Nomor kamar tersebut sudah terdaftar! Gunakan nomor lain.'
                ]
            ],
            'tipe_kamar'    => 'required',
            'harga_bulanan' => [
                'rules'  => 'required|numeric|greater_than[0]',
                'errors' => [
                    'numeric'      => 'Harga bulanan harus berupa angka.',
                    'greater_than' => 'Harga sewa harus lebih dari 0.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }

        $this->kamarModel->save([
            'nomor_kamar'   => $this->request->getPost('nomor_kamar'),
            'tipe_kamar'    => $this->request->getPost('tipe_kamar'),
            'harga_bulanan' => $this->request->getPost('harga_bulanan'),
            'fasilitas'     => $this->request->getPost('fasilitas'),
            'status'        => 'Tersedia'
        ]);

        return redirect()->to('/admin/kamar')->with('pesan', 'Data kamar berhasil ditambahkan.');
    }

    // UPDATE dengan Validasi Unik (Mengabaikan ID kamar yang sedang diedit)
    public function update($id)
    {
        $rules = [
            'nomor_kamar'   => [
                'rules'  => "required|is_unique[kamar.nomor_kamar,id,{$id}]|max_length[20]",
                'errors' => [
                    'is_unique' => 'Nomor kamar tersebut sudah digunakan oleh kamar lain.'
                ]
            ],
            'harga_bulanan' => 'required|numeric|greater_than[0]',
            'status'        => 'required|in_list[Tersedia,Terisi,Perbaikan]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', $this->validator->listErrors());
        }

        $this->kamarModel->update($id, [
            'nomor_kamar'   => $this->request->getPost('nomor_kamar'),
            'tipe_kamar'    => $this->request->getPost('tipe_kamar'),
            'harga_bulanan' => $this->request->getPost('harga_bulanan'),
            'fasilitas'     => $this->request->getPost('fasilitas'),
            'status'        => $this->request->getPost('status')
        ]);

        return redirect()->to('/admin/kamar')->with('pesan', 'Data kamar berhasil diperbarui.');
    }

    // DELETE dengan Pengecekan Status Kamar
    public function delete($id)
    {
        $kamar = $this->kamarModel->find($id);
        if ($kamar && $kamar['status'] === 'Terisi') {
            return redirect()->back()->with('error', 'Kamar yang sedang berstatus Terisi tidak boleh dihapus!');
        }

        $this->kamarModel->delete($id);
        return redirect()->to('/admin/kamar')->with('pesan', 'Data kamar berhasil dihapus.');
    }
}
