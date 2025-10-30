<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this
        ->seo()
        ->setTitle(' دسته بندی ها ');
        $categories = Category::where('parent' , 0)->latest()->paginate(20);

        return view('admin.content.categories.all' , compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this
        ->seo()
        ->setTitle('  ایجاد دسته بندی  ');
        return view('admin.content.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if($request->parent){
            $request->validate([
                'parent' => 'exists:categories,id'
            ]);
        }
        $request->validate([
            'title' => 'required|min:3'
        ]);
        
        Category::create([
            'name' => $request->title,
            'parent' => $request->parent ?? 0
        ]);
        return redirect(route('categories.index'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $this
        ->seo()
        ->setTitle(' ویرایش دسته بندی  ');
        return view('admin.content.categories.edit' , compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'title' => 'required|min:3'
        ]);
        
        $category->update([
            'name' => $request->title
        ]);
        return redirect(route('categories.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // Check if category has products or blogs
        if ($category->products()->exists() || $category->blogs()->exists()) {
            alert()->error('خطا', 'امکان حذف وجود ندارد. این دسته‌بندی دارای محصول یا مطلب مرتبط است.');
            return back();
        }

        $category->delete();
        
        alert()->success('موفق', 'دسته‌بندی با موفقیت حذف شد.');
        return back();
    }
}
