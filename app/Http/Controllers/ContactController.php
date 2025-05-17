<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(){

        $this
        ->seo()
        ->setTitle('پیشرو راه صنعت صاحل | تماس با ما');

        return view('contact');
    }
}
