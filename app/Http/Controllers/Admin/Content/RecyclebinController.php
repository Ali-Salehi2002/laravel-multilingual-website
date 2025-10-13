<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Product;
use App\Models\Projects;

class RecyclebinController extends Controller
{
    public function index()
    {
        $this
        ->seo()
        ->setTitle(' بازیابی ');
        $blogs = Blog::query();
        $blogs = $blogs->where('recyclebin',1)->latest()->get();

        $products = Product::query();
        $products = $products->where('recyclebin',1)->latest()->get();

        $projects = Projects::query();
        $projects = $projects->where('recyclebin',1)->latest()->get();

        return view('admin.content.recyclebin' , compact('blogs','products','projects'));
    }

    public function blogsrestore(Blog $blog){
        $blog->update(['recyclebin' => '0']);
        return back();
    }

    public function productsrestore(Product $product){
        $product->update(['recyclebin' => '0']);
        return back();
    }

    public function projectsrestore(Projects $project){
        $project->update(['recyclebin' => '0']);
        return back();
    }
    
    
    
    public function blogsdelete(Blog $blog){
        $blog->delete();
        return back();
    }

    public function productsdelete(Product $product){
        $product->delete();
        return back();
    }

    public function projectsdelete(Projects $project){
        $project->delete();
        return back();
    }
}
