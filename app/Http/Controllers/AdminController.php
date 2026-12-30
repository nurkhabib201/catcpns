<?php

namespace App\Http\Controllers;

use App\Models\ExamSession;
use App\Models\Package;
use App\Models\Question;
use App\Models\User;
use App\Support\ServerHealth;
use App\Support\VisitorStats;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'clients' => User::where('role', 'client')->count(),
            'packages' => Package::count(),
            'questions' => Question::count(),
            'completed_exams' => ExamSession::where('status', 'completed')->count(),
        ];

        $categoryStats = [];
        foreach (['TWK', 'TIU', 'TKP'] as $cat) {
            $pkgIds = Package::where('category', $cat)->pluck('id');
            $categoryStats[$cat] = [
                'packages' => $pkgIds->count(),
                'questions' => Question::whereIn('package_id', $pkgIds)->count(),
                'attempts' => ExamSession::whereIn('package_id', $pkgIds)->where('status', 'completed')->count(),
            ];
        }

        $recentExams = ExamSession::with(['user', 'package'])
            ->where('status', 'completed')
            ->latest('finished_at')
            ->limit(8)
            ->get();

        $visitorStats = VisitorStats::counts();
        $accountStats = VisitorStats::accountCounts();
        $serverHealth = ServerHealth::summary();

        return view('admin.dashboard', compact('stats', 'categoryStats', 'recentExams', 'visitorStats', 'accountStats', 'serverHealth'));
    }

    public function participants(): View
    {
        $clients = User::where('role', 'client')
            ->withCount(['examSessions as completed_exams_count' => fn ($q) => $q->where('status', 'completed')])
            ->withAvg(['examSessions as avg_score' => fn ($q) => $q->where('status', 'completed')], 'total_score')
            ->latest()
            ->paginate(15);

        return view('admin.participants', compact('clients'));
    }
}
