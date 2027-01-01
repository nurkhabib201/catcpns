<?php

namespace App\Http\Controllers;

use App\Support\MateriContent;
use Illuminate\View\View;

class MateriController extends Controller
{
    public function index(): View
    {
        return view('materi.index', [
            'categories' => MateriContent::categories(),
        ]);
    }

    public function twk(): View
    {
        return $this->show('twk');
    }

    public function tiu(): View
    {
        return $this->show('tiu');
    }

    public function tkp(): View
    {
        return $this->show('tkp');
    }

    public function kedinasan(): View
    {
        return $this->show('kedinasan');
    }

    public function lainnya(): View
    {
        return $this->show('lainnya');
    }

    private function show(string $key): View
    {
        $materi = MateriContent::get($key);

        abort_if($materi === null, 404);

        return view('materi.show', [
            'materi' => $materi,
            'categories' => MateriContent::categories(),
        ]);
    }
}
