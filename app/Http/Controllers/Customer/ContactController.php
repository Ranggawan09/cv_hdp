<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

class ContactController extends Controller
{
    /**
     * Tampilkan halaman kontak dan lokasi CV Hari Dua Putra.
     */
    public function index()
    {
        return view('customer.contact');
    }
}
