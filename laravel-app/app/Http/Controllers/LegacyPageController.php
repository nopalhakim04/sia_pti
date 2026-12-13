<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LegacyPageController extends Controller
{
    public function __invoke(Request $request): Response
    {
        if ($request->user()->role === 'mahasiswa' && $request->query('page') === 'dashboard') {
            return redirect()->route('student.dashboard');
        }

        $legacyIndex = base_path('legacy/frontend/index.php');
        abort_unless(is_file($legacyIndex), Response::HTTP_NOT_FOUND);

        $_GET = $request->query->all();
        $_POST = $request->request->all();
        $_SERVER['REQUEST_METHOD'] = $request->method();

        $bufferLevel = ob_get_level();
        ob_start();

        try {
            require $legacyIndex;
            $html = ob_get_contents();
        } finally {
            while (ob_get_level() > $bufferLevel) {
                ob_end_clean();
            }
        }

        if ($html === false) {
            throw new \RuntimeException('Halaman lama gagal dirender.');
        }

        return response($html);
    }
}
