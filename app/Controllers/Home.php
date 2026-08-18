<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $spa = FCPATH . 'index.html';
        if (is_file($spa)) {
            return $this->response
                ->setHeader('Content-Type', 'text/html; charset=UTF-8')
                ->setBody(file_get_contents($spa));
        }

        return view('home');
    }
}
