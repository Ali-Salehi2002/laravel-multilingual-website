<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Attribute;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this
        ->seo()
        ->setTitle(' محصولات ');
        $products = Product::query();
        $products = $products->where('recyclebin',0)->where('preview',0)->latest()->simplePaginate(20);
        return view('admin.content.products.all' , compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this
        ->seo()
        ->setTitle('  ایجاد محصول  ');
        return view('admin.content.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validData = $request->validate([
            'title' => 'required',
            'mainimg' =>'required',
            'dmainimg' =>'required',
            'description' => 'required',
            'usage' => 'required',
            'value' => 'required',
            'howto' => 'required',
            'benefits' => 'required',
            'safety' => 'required',
            'bag' => 'required',
            'environment' => 'required',
            'exprationtime' => 'required',
            'categories' => 'required',
            'attributes' => 'array',
            'preview' => 'required',
            'metadesc' => 'max:160',
        ]);

        $product = Product::create($validData);
        $product->categories()->sync($validData['categories']);

        if($request->filled('attributes')){
            $attributes = collect($validData['attributes']);
            $attributes->each(function($item) use ($product) {
                if(is_null($item['name']) || is_null($item['value'])) return;
    
                $attr = Attribute::firstOrCreate(
                    ['name' => $item['name']]
                );
    
                $attr_value = $attr->values()->firstOrCreate(
                    ['value' => $item['value']]
                );
    
                $product->attributes()->attach($attr->id , ['value_id' => $attr_value->id ]);
            }); 
        }

        if($validData['preview']){
            return redirect(url('admin/preview'));        
        }else{
            return redirect(url('admin/products'));             
        }       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $this
        ->seo()
        ->setTitle(' ویرایش محصول ');
        return view('admin.content.products.edit' , compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validData = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'usage' => 'required',
            'value' => 'required',
            'howto' => 'required',
            'mainimg' => 'required',
            'dmainimg' =>'required',
            'benefits' => 'required',
            'safety' => 'required',
            'bag' => 'required',
            'environment' => 'required',
            'exprationtime' => 'required',
            'categories' => 'required',
            'attributes' => 'array',
            'preview' => 'required',
            'metadesc' => 'max:160',
        ]);
        

        $product->update($validData);
        
        $product->categories()->sync($validData['categories']);

        $product->attributes()->detach();
        if($request->filled('attributes')){
            $this->attachAttributesToProduct($product, $validData);
        }
        if($validData['preview']){
            return redirect(url('admin/preview'));        
        }else{
            return redirect(url('admin/products'));             
        } 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->update(['recyclebin' => '1']);
        return back();
    }
    protected function attachAttributesToProduct(Product $product, array $validData): void
    {
        $attributes = collect($validData['attributes']);
        $attributes->each(function ($item) use ($product) {
            if (is_null($item['name']) || is_null($item['value'])) return;

            $attr = Attribute::firstOrCreate(
                ['name' => $item['name']]
            );

            $attr_value = $attr->values()->firstOrCreate(
                ['value' => $item['value']]
            );

            $product->attributes()->attach($attr->id, ['value_id' => $attr_value->id]);
        });
    }
}
