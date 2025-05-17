<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Projects;
use App\Models\Blog;


class IndexController extends Controller
{
    public function index(){
        
        $this
        ->seo()
        ->setTitle('پیشرو راه صنعت صاحل')
        ->setDescription('');

        $products = Product::where('recyclebin',0)->where('topsale',1)->latest()->take(6)->get();
        $projects = Projects::where('recyclebin',0)->where('status', 1 )->latest()->take(4)->get();
        $blogs = Blog::where('recyclebin',0)->latest()->take(3)->get();
        return view('index' , compact('products','projects','blogs'));
    }
}
