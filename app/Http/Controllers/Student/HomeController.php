<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\Message;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $mine = Incident::where('reporter_user_id', auth()->id());

        $recent = (clone $mine)
            ->with('location')
            ->withCount(['messages as unread_messages' => fn ($q) => $q
                ->where('sender_id', '!=', auth()->id())
                ->whereNull('read_at')])
            ->latest('submitted_at')
            ->take(3)
            ->get();

        return view('student.home', [
            'recent' => $recent,
            'totalReports' => (clone $mine)->count(),
            'unreadMessages' => Message::whereIn('incident_id', Incident::where('reporter_user_id', auth()->id())->select('id'))
                ->where('sender_id', '!=', auth()->id())
                ->whereNull('read_at')
                ->count(),
        ]);
    }
}
