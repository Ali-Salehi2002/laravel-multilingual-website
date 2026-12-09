<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Projects;
use App\Models\Blog;
use App\Support\PublicContentTranslations;


class IndexController extends Controller
{
    public function index(PublicContentTranslations $translator){
        
        $this
        ->seo()
        ->setTitle(__('site.company'))
        ->setDescription('');

        $products = Product::where('recyclebin',0)->where('topsale',1)->latest()->take(6)->get();
        $projects = Projects::where('recyclebin',0)->where('status', 1 )->latest()->take(4)->get();
        $blogs = Blog::where('recyclebin',0)->latest()->take(3)->get();
        $projectTranslations = $translator->cards($projects, withSummary: true, fetchMissing: false);
        $blogTranslations = $translator->records($blogs, ['title', 'minidescription'], fetchMissing: false);

        return view('index', compact('products', 'projects', 'blogs', 'projectTranslations', 'blogTranslations'));
    }
}
