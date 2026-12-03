<?php

namespace App\Http\Controllers;

use App\Support\PublicSite;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index(){
        
        $this
        ->seo()
        ->setTitle(PublicSite::title(__('site.nav.about')));

        return view('about');
    }
}
