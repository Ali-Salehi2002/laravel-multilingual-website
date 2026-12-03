@extends('layouts.app')

@section('content')
    @include('partials._page_heading', [
        'heading' => $cat,
        'parentRoute' => 'product',
        'parentLabel' => __('site.nav.products'),
    ])
    @include('partials._product_grid')
@endsection
