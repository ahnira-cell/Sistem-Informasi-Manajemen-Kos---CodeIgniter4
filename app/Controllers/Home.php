<?php

namespace App\Controllers;

use App\Models\KamarModel;

class Home extends BaseController
{
    public function index(): string
    {
        $kamarModel = new KamarModel();

        $data = [
            'title'          => 'SIM-Kos Modern - Hunian Nyaman & Strategis',
            'kamar'          => $kamarModel->orderBy('status', 'ASC')->findAll(),
            'kamar_tersedia' => $kamarModel->where('status', 'Tersedia')->countAllResults(),
        ];

        return view('landing_page', $data);
    }
}
