<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Blog;

class HomeController extends Controller
{
    public function index(){
        $blog = Blog::all();
        return view('index', compact('blog'));
    }
    public function helloWorld(){
        return 'Hello world 2!';
    }

    public function helloWorld2(){
        return view('home.showData');
    }
}
