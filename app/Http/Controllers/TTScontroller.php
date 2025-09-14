<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TTSController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function generate(Request $request)
    {
        $text = $request->input('text');

        if (!$text) {
            return redirect('/')->with('error', 'Digite algum texto.');
        }

        // API VoiceRSS
        $apiKey = '86846cee6ae04467b53a1fc311ecca55';
        $url = 'http://api.voicerss.org/?key=' . $apiKey . '&hl=pt-br&src=' . urlencode($text);

        // Salvar áudio localmente
        $audioContent = Http::get($url)->body();
        $fileName = 'tts_' . time() . '.mp3';
        $filePath = public_path($fileName);
        file_put_contents($filePath, $audioContent);

        return redirect('/')->with('audio', '/' . $fileName);
}
}
