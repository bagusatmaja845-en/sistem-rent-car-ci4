<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $role = session()->get('role');
        $allowedRoles = $arguments ?? [];

        if (! $role || (! empty($allowedRoles) && ! in_array($role, $allowedRoles, true))) {
            if ($role === 'pelanggan') {
                return redirect()->to('/katalog')->with('errors', ['Anda tidak memiliki akses ke halaman tersebut.']);
            }

            return redirect()->to('/login')->with('errors', ['Akses ditolak.']);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi setelah request
    }
}