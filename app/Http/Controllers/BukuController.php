<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Contracts\View\View;

class BukuController extends Controller
{
    public function index(): View
    {
        return view('buku', [
            'bukuList' => Buku::all(),
        ]);
    }

    public function buku(): View
    {
        return $this->index();
    }
}
