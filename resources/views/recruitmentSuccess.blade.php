@extends('layouts.app')

@section('content')
    @include('partials._page_heading', ['heading' => __('site.nav.careers')])

    <section class="max-w-3xl mx-auto px-6 py-12">
        <div class="bg-white rounded-xl border border-[#778da9]/20 p-8 text-center shadow-sm">
            <p class="text-lg font-bold">{{ __('recruitment.success') }}</p>
        </div>
    </section>
@endsection
