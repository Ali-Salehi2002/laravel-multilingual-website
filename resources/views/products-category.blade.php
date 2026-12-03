@extends('layouts.app')

@section('content')
    @include('partials._page_heading', [
        'heading' => $cat,
        'parentRoute' => 'product',
        'parentLabel' => __('site.nav.products'),
    ])
    @include('partials._product_grid', [
        'items' => $products->getCollection()->concat($subproduct1 ?? [])->concat($subproduct2 ?? []),
    ])
@endsection
