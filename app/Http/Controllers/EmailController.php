<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\SendEmailDemo;

class EmailController extends Controller
{
    public function sendEmail(Request $request)
    {
        // 1. Validasi input yang masuk
        $validated = $request->validate([
            'email' => 'required|email', // Wajib diisi dan harus format email yang valid
        ]);

        // 2. Ambil email dari data yang sudah divalidasi
        $email = $validated['email'];

        $details = [
            'title' => 'Pesan dari Jimly',
            'body' => 'Ini adalah contoh email yang dikirim menggunakan Laravel.'
        ];

        \Mail::to($email)->send(new SendEmailDemo($details));

        return response()->json([
            'message' => 'Email telah berhasil dikirim ke ' . $email
        ]);
    }
}
