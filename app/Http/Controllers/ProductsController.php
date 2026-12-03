<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Support\PublicSite;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index(){
        $this
        ->seo()
        ->setTitle(PublicSite::title(__('site.nav.products')));

        $products = Product::where('recyclebin',0)->latest()->simplepaginate(18);

        return view('products' , compact('products'));
    }
   
    public function category(Category $category){
        $this
        ->seo()
        ->setTitle($category->name);

        $cat = $category->name;
        $products = $category->products()->latest()->simplepaginate(18);

        if(count($category->child) == 0){
            return view('products-category' , compact('products','cat'));
        }else if($category->id == 22){
            $subproduct1 = $category->child[0]->products()->get();
            $subproduct2 = $category->child[1]->products()->get();
            return view('products-category' , compact('products','cat','subproduct1','subproduct2'));

        }else if($category->id == 24){
            $subproduct1 = $category->child[0]->products()->get();
            return view('products-category' , compact('products','cat','subproduct1'));
        }else if($category->id == 21){
            $subproduct1 = $category->child[0]->products()->get();
            $subproduct2 = $category->child[1]->products()->get();
            return view('products-category' , compact('products','cat','subproduct1','subproduct2'));
        }
    }

    public function details(Product $product){
        
        $this
        ->seo()
        ->setTitle($product->title)
        ->setDescription($product->metadesc);

        return view('product-details' , compact('product'));
    }
}
