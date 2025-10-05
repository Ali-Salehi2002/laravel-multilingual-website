<?php

namespace App\Http\Controllers\Admin\content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Product;
use App\Models\Projects;

class PreviewController extends Controller
{
    
    public function index()
    {
        $this
        ->seo()
        ->setTitle(' پیش فرض ها ');
        $blogs = Blog::query();
        $blogs = $blogs->where('recyclebin',0)->where('preview',1)->latest()->get();

        $products = Product::query();
        $products = $products->where('recyclebin',0)->where('preview',1)->latest()->get();

        $projects = Projects::query();
        $projects = $projects->where('recyclebin',0)->where('preview',1)->latest()->get();

        return view('admin.content.previews' , compact('blogs','products','projects'));
    }

    public function productactivation(Product $product)
    {
        $product->update(['preview' => '0']);
        return back();
    }

    public function projectactivation(Projects $project)
    {
        $project->update(['preview' => '0']);
        return back();
    }

    public function blogactivation(Blog $blog)
    {
        $blog->update(['preview' => '0']);
        return back();
    }
}
