<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use App\Models\MediaAsset;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_articles' => Article::count(),
            'published_articles' => Article::where('status', 'published')->count(),
            'total_users' => User::count(),
            'total_media' => MediaAsset::count(),
        ];

        $usersByRole = User::with('role')->get()->groupBy(function($user) {
            return $user->role ? $user->role->name : 'Unassigned';
        })->map->count();

        return view('admin.dashboard', compact('stats', 'usersByRole'));
    }
}
