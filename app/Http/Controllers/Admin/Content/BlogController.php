<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{ 
    /** 
     * Display a listing of the resource.
     */
    public function index()
    {
        $this
        ->seo()
        ->setTitle(' همه مقاله ها  ');

        $blogs = Blog::query();
        $blogs = $blogs->where('recyclebin',0)->where('preview',0)->latest()->simplePaginate(20);
        return view('admin.content.blogs.all' , compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this
        ->seo()
        ->setTitle('  ایجاد مقاله  ');
        return view('admin.content.blogs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validData = $request->validate([
            'title' => 'required',
            'minidescription' =>'max:255',
            'description' => 'required',
            'mainimg' => 'required',
            'preview' => 'required',
            'metadesc' => 'max:160',
        ]);

        $blog = Blog::create($validData);

        if($validData['preview']){
            return redirect(url('admin/preview'));        
        }else{
            return redirect(url('admin/blogs'));        
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        $this
        ->seo()
        ->setTitle('  ویرایش مقاله  ');
        return view('admin.content.blogs.edit' , compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $validData = $request->validate([
            'title' => 'required',
            'minidescription' =>'max:255',
            'description' => 'required',
            'mainimg' => 'required',
            'preview' => 'required',
            'metadesc' => 'max:160',
        ]);
        

        $blog->update($validData);
      
        if($validData['preview']){
            return redirect(url('admin/preview'));        
        }else{
            return redirect(url('admin/blogs'));        
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        $blog->update(['recyclebin' => '1']);
        return back();
    }
}
