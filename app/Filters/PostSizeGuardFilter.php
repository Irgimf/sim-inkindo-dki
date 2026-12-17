<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Guard against PHP discarding $_POST/$_FILES when Content-Length exceeds `post_max_size`,
 * preventing a confusing CSRF SecurityException #403 and returning a helpful error instead.
 */
class PostSizeGuardFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (strtoupper($request->getMethod()) !== 'POST') {
            return null;
        }

        $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
        if ($contentLength > 0 && empty($_POST) && empty($_FILES)) {
            $limit = (string) (ini_get('post_max_size') ?: 'server limit');
            session()->setFlashdata(
                'error',
                'Ukuran total unggahan melebihi batas server (' . $limit . '). Silakan gunakan gambar/file berukuran lebih kecil atau sesuaikan/crop terlebih dahulu.'
            );

            $referer = (string) $request->getServer('HTTP_REFERER');
            if ($referer !== '' && str_starts_with($referer, rtrim((string) base_url(), '/'))) {
                return redirect()->to($referer);
            }

            return redirect()->back();
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
