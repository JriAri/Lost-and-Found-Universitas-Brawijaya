<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $path = $request->getUri()->getPath();
        
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('auth/login'));
        }
        
        if (strpos($path, 'admin') !== false && session()->get('role') !== 'admin') {
            return redirect()->to(base_url('auth/login'));
        }
        
        if (strpos($path, 'user') !== false && session()->get('role') !== 'user') {
            return redirect()->to(base_url('auth/login'));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
