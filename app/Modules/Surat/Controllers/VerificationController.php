<?php

namespace App\Modules\Surat\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Surat\Services\DocumentVerificationService;
use Illuminate\Http\Request;

/** Halaman publik verifikasi keaslian dokumen (dituju oleh QR Code pada surat). */
class VerificationController extends Controller
{
    public function index()
    {
        return view('modules.surat.verification.index');
    }

    public function lookup(Request $request)
    {
        $data = $request->validate(['token' => ['required', 'string', 'max:200']]);
        // Menerima token murni maupun URL lengkap hasil tempel dari QR.
        $token = basename(parse_url(trim($data['token']), PHP_URL_PATH) ?: $data['token']);

        return redirect()->route('surat.verify', $token);
    }

    public function show(string $token, DocumentVerificationService $verifier)
    {
        return view('modules.surat.verification.show', ['result' => $verifier->verify($token)]);
    }
}
