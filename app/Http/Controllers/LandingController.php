<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class LandingController extends Controller
{
    public function index()
    {
        return view('landing', [
            'app' => config('cekapd'),
        ]);
    }

    public function download()
    {
        // Utama: arahkan ke APK di GitHub Release.
        if ($url = config('cekapd.apk_url')) {
            return redirect()->away($url);
        }

        // Cadangan: layani berkas dari storage server.
        $file = config('cekapd.apk_file');
        $disk = Storage::disk('local');

        if (! $disk->exists($file)) {
            return redirect(route('home') . '#unduh')
                ->with('error', 'Berkas APK belum tersedia di server. Silakan hubungi pengelola.');
        }

        $name = 'CekAPD-v' . config('cekapd.version') . '.apk';

        return $disk->download($file, $name, [
            'Content-Type' => 'application/vnd.android.package-archive',
        ]);
    }
}