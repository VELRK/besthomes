<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class BaseApiController extends ResourceController
{
    protected $format = 'json';

    protected function getJsonInput(): array
    {
        $raw = trim((string) $this->request->getBody());
        if ($raw !== '') {
            $json = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
                return $json;
            }
        }

        $post = $this->request->getPost();

        return is_array($post) ? $post : [];
    }

    protected function ok($data, int $code = ResponseInterface::HTTP_OK)
    {
        return $this->respond($data, $code);
    }

    protected function created($data)
    {
        return $this->respondCreated($data);
    }

    protected function failNotFoundMessage(string $message = 'Resource not found')
    {
        return $this->failNotFound($message);
    }
}
