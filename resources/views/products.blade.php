@extends('layouts.app')

@section('content')
    @include('partials._page_heading', ['heading' => __('site.nav.products')])
    @include('partials._product_grid', ['items' => $products])
@endsection
