<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\PublicContentTranslations;
use App\Support\PublicSite;

class ProductsController extends Controller
{
    public function index(PublicContentTranslations $translator)
    {
        $this->seo()->setTitle(PublicSite::title(__('site.nav.products')));

        $products = Product::where('recyclebin', 0)->with('categories')->latest()->simplePaginate(18);
        $items = $products->getCollection();

        return view('products', compact('products', 'items') + $this->catalogTranslations($items, $translator));
    }

    public function category(Category $category, PublicContentTranslations $translator)
    {
        $products = $category->products()->with('categories')->latest()->simplePaginate(18);
        $items = $products->getCollection();
        $childrenCount = match ((int) $category->id) {
            21, 22 => 2,
            24 => 1,
            default => 0,
        };

        if ($childrenCount > 0) {
            $children = $category->child()->limit($childrenCount)->with('products.categories')->get();
            $items = $items->concat($children->flatMap->products);
        }

        $translations = $this->catalogTranslations($items, $translator, $category);
        $cat = $translations['categoryTranslations'][$category->id]['name'] ?? $category->name;
        $this->seo()->setTitle($cat);

        return view('products-category', compact('products', 'items', 'cat') + $translations);
    }

    public function details(Product $product, PublicContentTranslations $translator)
    {
        $product->load('categories', 'attributes');
        $translation = $translator->records(
            [$product],
            ['title', 'metadesc', 'value', 'environment', 'exprationtime', 'bag'],
            ['description', 'usage', 'howto', 'benefits', 'safety'],
        )[$product->id] ?? [];
        $isPublished = !$product->preview && !$product->recyclebin;
        $categoryTranslations = $translator->records($isPublished ? $product->categories : [], ['name']);
        $attributeTranslations = $translator->records($isPublished ? $product->attributes : [], ['name']);
        $valueTranslations = $translator->records(
            $isPublished ? $product->attributes->map(fn ($attribute) => $attribute->pivot->value)->filter() : [],
            ['value'],
        );
        $productTitle = $translation['title'] ?? $product->title;

        $this->seo()
            ->setTitle($productTitle)
            ->setDescription($translation['metadesc'] ?? $product->metadesc);

        return view('product-details', compact(
            'product', 'productTitle', 'translation', 'categoryTranslations', 'attributeTranslations', 'valueTranslations',
        ));
    }

    private function catalogTranslations($products, PublicContentTranslations $translator, ?Category $category = null): array
    {
        $categories = $products->filter(fn ($product) => !$product->preview && !$product->recyclebin)
            ->flatMap->categories;

        if ($category) {
            $categories->push($category);
        }

        return [
            'productTranslations' => $translator->records($products, ['title']),
            'categoryTranslations' => $translator->records($categories->unique('id'), ['name']),
        ];
    }
}
