<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Kalau ada data (misalnya pricing, testimonial) bisa dikirim ke view
        $data = [
            'title' => 'PT ABTIMA',
        ];

        return view('home', $data);
    }
}
