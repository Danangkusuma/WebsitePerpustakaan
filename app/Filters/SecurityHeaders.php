<?php

namespace App\Filters;

use CodeIgniter\Filters\SecureHeaders as BaseSecureHeaders;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class SecurityHeaders extends BaseSecureHeaders
{
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response = parent::after($request, $response, $arguments);

        $baseURL = strtolower(trim((string) env('APP_BASE_URL', '')));
        if (ENVIRONMENT === 'production' && str_starts_with($baseURL, 'https://')) {
            $response->setHeader('Strict-Transport-Security', 'max-age=31536000');
        }

        header_remove('X-Powered-By');

        return $response;
    }
}
