<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->has('user_id')) {
            helper('url');

            return redirect()->to(site_url('login'))
                ->with('error', 'Silakan masuk untuk melanjutkan.');
        }

        $allowedRoles = $arguments ?? [];

        if ($allowedRoles === [] || ! in_array(session()->get('role'), $allowedRoles, true)) {
            helper('url');

            return redirect()->to(site_url('dashboard'))
                ->with('error', 'Anda tidak memiliki izin untuk mengakses halaman tersebut.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
