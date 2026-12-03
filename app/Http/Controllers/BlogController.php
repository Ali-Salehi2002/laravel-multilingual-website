<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Support\PublicSite;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $this
            ->seo()
            ->setTitle(PublicSite::title(__('site.nav.blogs')));

        $query = Blog::query()
            ->where('recyclebin', 0);

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('minidescription', 'like', "%{$search}%");
            });
        }

        $blogs = $query->latest()->simplePaginate(18)->withQueryString();

        return view('blog', [
            'blogs'  => $blogs,
            'search' => $search ?? null,
        ]);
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
