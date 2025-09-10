<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get counts for dashboard
        $documentsCount = \App\Models\Document::count();
        $announcementsCount = \App\Models\Announcement::where('status', 'published')->count();
        $usersCount = \App\Models\User::where('status', 'active')->count();
        
        // Get recent documents
        $recentDocuments = \App\Models\Document::with('user')
            ->latest()
            ->limit(5)
            ->get();
        
        // Get recent announcements
        $recentAnnouncements = \App\Models\Announcement::with('user')
            ->latest()
            ->limit(5)
            ->get();
        
        return view('dashboard', compact(
            'documentsCount',
            'announcementsCount', 
            'usersCount',
            'recentDocuments',
            'recentAnnouncements'
        ));
    }
}
