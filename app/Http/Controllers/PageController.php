<?php

namespace App\Http\Controllers;

use App\Models\Post;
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
        $user = User::find(1);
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
        $posts = Post::all();

        return view('blog', [
            'posts' => $posts
        ]);
    }

    public function project() : View 
    {
        return view('project', [
            'name' => 'Project Andi', 
            'desc' => 'Project Andi'
        ]);
    }
}
