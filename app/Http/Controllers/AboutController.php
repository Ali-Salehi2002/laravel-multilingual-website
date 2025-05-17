<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index(){
        
        $this
        ->seo()
        ->setTitle('پیشرو راه صنعت صاحل |  درباره ما');

        return view('about');
    }
}
