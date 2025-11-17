<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home() : View
    {
        return view('home');
    }
    public function about() : View
    {
        $user = User::find();
        return view('about', [
            'user' => $user
        ]);
    }
    public function contact() : View
    {
        return view('contact');
    }
    public function blog() : View
    {
        return view('blog');
    }

    public function project() : View 
    {
        return view('project', [
            'name' => 'Project Andi', 
            'desc' => 'Project Andi'
        ]);
    }
}
