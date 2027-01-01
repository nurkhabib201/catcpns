<?php

namespace App\Http\Controllers;

use App\Models\ExamSession;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        $activeCategory = strtoupper($request->query('category', 'SKD'));
        if (! in_array($activeCategory, ['SKD', 'KEDINASAN', 'TWK', 'TIU', 'TKP'], true)) {
            $activeCategory = 'SKD';
        }

        // Paket bank soal internal (is_active=false) tidak tampil ke peserta;
        // soalnya hanya ikut terundi lewat ExamQuestionDraw.
        $packages = Package::withCount('questions')
            ->where('is_active', true)
            ->where('category', $activeCategory)
            ->orderBy('number')
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'SKD' => Package::where('is_active', true)->where('category', 'SKD')->count(),
            'KEDINASAN' => Package::where('is_active', true)->where('category', 'KEDINASAN')->count(),
            'TWK' => Package::where('is_active', true)->where('category', 'TWK')->count(),
            'TIU' => Package::where('is_active', true)->where('category', 'TIU')->count(),
            'TKP' => Package::where('is_active', true)->where('category', 'TKP')->count(),
        ];

        $userSessions = ExamSession::where('user_id', Auth::id())
            ->whereIn('package_id', $packages->pluck('id'))
            ->get()
            ->groupBy('package_id');

        return view('packages.index', [
            'activeCategory' => $activeCategory,
            'packages' => $packages,
            'counts' => $counts,
            'userSessions' => $userSessions,
        ]);
    }
}
