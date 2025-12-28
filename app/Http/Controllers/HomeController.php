<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $topUsers = \App\Models\User::whereDoesntHave('roles', function ($q) {
            $q->whereIn('name', ['super_admin', 'admin', 'moderator']);
        })->orderBy('points', 'desc')->take(5)->get();

        return view('home', compact('topUsers'));
    }
}
