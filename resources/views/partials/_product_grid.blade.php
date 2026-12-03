@use('App\Support\PublicSite')

<section class="max-w-7xl mx-auto px-6 py-12">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($items as $product)
            <a href="{{ PublicSite::route('productdetail', ['product' => $product]) }}"
               class="group overflow-hidden rounded-xl bg-white shadow-sm border border-[#778da9]/15 hover:shadow-md transition-shadow">
                @if ($product->mainimg)
                    <img src="{{ asset($product->mainimg) }}" alt="" loading="lazy"
                         class="w-full aspect-[4/3] object-contain">
                @endif
                <div class="p-5">
                    <h2 class="font-bold group-hover:text-[#415a77] transition-colors" dir="auto">{{ $productTranslations[$product->id]['title'] ?? $product->title }}</h2>
                    @if ($product->categories->isNotEmpty())
                        <ul class="mt-2 flex flex-wrap gap-2 text-sm text-[#415a77]">
                            @foreach ($product->categories as $category)
                                <li dir="auto">{{ $categoryTranslations[$category->id]['name'] ?? $category->name }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </a>
        @empty
            <p class="col-span-full py-10 text-center text-[#415a77]">{{ __('site.products.empty') }}</p>
        @endforelse
    </div>

    <div class="mt-10 flex justify-center">
        {{ $products->links() }}
    </div>
</section>
