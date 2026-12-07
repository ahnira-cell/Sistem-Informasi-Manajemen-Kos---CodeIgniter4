<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class GuestFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('logged_in')) {
            $tujuan = session()->get('role') === 'admin' ? '/admin/dashboard' : '/penghuni/dashboard';
            return redirect()->to($tujuan);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
