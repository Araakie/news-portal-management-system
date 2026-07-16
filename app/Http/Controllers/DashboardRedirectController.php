<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardRedirectController extends Controller
{
    public function handle()
    {
        // Mengambil string nama role langsung dari relasi (Admin, Editor, Jurnalis, Author)
        $roleName = Auth::user()->role->name; 

        return match ($roleName) {
            'Admin'    => redirect()->route('admin.dashboard'),
            'Editor'   => redirect()->route('editor.dashboard'),
            'Author'   => redirect()->route('author.dashboard'),
            'Jurnalis' => redirect()->route('jurnalis.dashboard'),
            default    => redirect()->route('home'),
        };
    }
}