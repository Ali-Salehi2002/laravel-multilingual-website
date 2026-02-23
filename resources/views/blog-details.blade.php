@extends('layouts.app')

@section('content')

<!-- Breadcrumb -->
<div class="w-full bg-[#1b263b] text-[#e0e1dd] py-6">
    <div class="max-w-5xl mx-auto flex flex-col items-center">
        <h2 class="text-xl font-semibold">جزیات مقاله</h2>

        <div class="mt-2 text-sm">
            <a href="/" class="hover:text-[#778da9] transition">خانه</a>
            <span class="mx-2">/</span>
            <span>جزیات مقاله</span>
        </div>
    </div>
</div>

<!-- Blog Detail -->
<main class="max-w-5xl mx-auto px-4 py-10 text-[#1b263b] rtl">

    <article class="space-y-8">

        <!-- Image -->
        <div class="w-full rounded-2xl overflow-hidden shadow-lg">
            <img 
                src="{{ $blog->mainimg }}" 
                alt="{{ $blog->title }}"
                class="w-full h-auto object-cover"
            >
        </div>

        <!-- Title -->
        <h1 class="text-3xl font-bold leading-relaxed text-[#1b263b]">
            {{ $blog->title }}
        </h1>

        <!-- Mini Description -->
        @if(!empty($blog->minidescription))
        <blockquote class="border-r-4 border-[#415a77] pr-4 text-[#415a77] italic">
            {{ $blog->minidescription }}
        </blockquote>
        @endif

        <!-- Content -->
        <div class="prose prose-lg max-w-none text-[#1b263b] removeal" id="imgresponsive">
            {!! $blog->description !!}
        </div>

    </article>

</main>

@endsection


@section('javascript')
<script>
document.addEventListener('DOMContentLoaded', () => {

    const removeal = document.querySelector('.removeal');
    if(removeal){
        removeal.innerHTML = removeal.innerHTML.replace(/&nbsp;/g,' ');
    }

    // Responsive media inside blog content
    const container = document.getElementById('imgresponsive');

    if(container){
        container.querySelectorAll('img').forEach(img=>{
            img.classList.add('w-full','h-auto','rounded-xl','my-4');
        });

        container.querySelectorAll('video').forEach(video=>{
            video.classList.add('w-full','h-auto','rounded-xl','my-4');
        });
    }

});
</script>
@endsection