<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(){
        
        $this
        ->seo()
        ->setTitle('پیشرو راه صنعت صاحل | مقاله ها');
    
        $blogs = Blog::where('recyclebin',0)->latest()->simplepaginate(18);
        return view('blog' , compact('blogs'));
    }

    public function details(Blog $blog){
        $this
        ->seo()
        ->setTitle($blog->title)
        ->setDescription($blog->metadesc);
        
        $relatedBlogs = Blog::query()
            ->where('recyclebin', 0)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(3)
            ->get();

        return view('blog-details' , compact('blog', 'relatedBlogs'));
    }
}
