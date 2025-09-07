<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
    public function aboutus()
    {
        //dd("12");
        return view('about');
    }
    public function products()
    {
        //dd("12");
        return view('products');
    }

    public function contactus()
    {
        //dd("12");
        return view('contactus');
    }
}
