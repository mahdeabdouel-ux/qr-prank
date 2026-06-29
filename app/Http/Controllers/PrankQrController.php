<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PrankQrController extends Controller
{
    // 1. Menampilkan halaman form awal
    public function index()
    {
        return view('prank_generator');
    }

    // 2. Memproses pembuatan QR Code khusus foto lolucon
    public function generate(Request $request)
    {
        // Alur otomatis: Kita langsung kunci targetnya ke file lokal foto lolucon kita
        $targetUrl = url('images/hantu.jpeg');

        // Generate QR Code berbentuk SVG dengan ukuran 300px
        $qrCodeImage = QrCode::size(300)
                             ->color(0, 0, 0) // Opsional: Beri warna merah biar menarik
                             ->generate($targetUrl);

        return view('prank_generator', [
            'qrCode' => $qrCodeImage,
            'targetUrl' => $targetUrl
        ]);
    }
    public function showPrank()
    {
        return view('prank_target');
    }
}
