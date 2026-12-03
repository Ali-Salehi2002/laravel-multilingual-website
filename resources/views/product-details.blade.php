@extends('layouts.app')

@use('App\Support\PublicSite')

@section('content')
    @include('partials._page_heading', [
        'heading' => __('site.products.details'),
        'parentRoute' => 'product',
        'parentLabel' => __('site.nav.products'),
    ])

    <article class="max-w-5xl mx-auto px-6 py-12">
        <div class="rounded-2xl border border-[#778da9]/15 bg-white shadow-sm p-6 sm:p-8 space-y-6
                    [&_img]:max-w-full [&_img]:h-auto [&_video]:max-w-full [&_video]:h-auto [&_iframe]:max-w-full">
            @if ($product->mainimg)
                <img src="{{ asset($product->mainimg) }}" alt="" class="mx-auto max-h-72 w-auto object-contain">
            @endif

            <h2 class="text-xl sm:text-2xl font-bold" dir="auto">{{ $productTitle }}</h2>

            @if ($product->categories->isNotEmpty())
                <div class="flex flex-wrap items-baseline gap-2 text-sm">
                    <span class="font-semibold">{{ __('site.products.category') }}</span>
                    @foreach ($product->categories as $category)
                        <a href="{{ PublicSite::route('productcategory', ['category' => $category]) }}" dir="auto"
                           class="rounded-lg bg-[#e0e1dd] px-3 py-1 hover:bg-[#778da9]/25">{{ $categoryTranslations[$category->id]['name'] ?? $category->name }}</a>
                    @endforeach
                </div>
            @endif

            <div dir="auto" class="text-[#415a77] leading-relaxed">{!! $translation['description'] ?? $product->description !!}</div>

            <section>
                <h3 class="font-semibold mb-2">{{ __('site.products.applications') }}</h3>
                <div dir="auto" class="text-[#415a77] leading-relaxed">{!! $translation['usage'] ?? $product->usage !!}</div>
            </section>

            <section x-data="{ tab: 'directions' }">
                <div class="flex flex-wrap gap-2">
                    @foreach (['directions', 'benefits', 'safety', 'specifications'] as $section)
                        <button type="button" @click="tab = @js($section)" :aria-pressed="tab === @js($section)"
                                :class="tab === @js($section) ? 'bg-[#1b263b] text-white' : 'bg-[#e0e1dd] text-[#1b263b]'"
                                class="rounded-lg px-3 py-2 text-sm font-semibold">
                            {{ __('site.products.'.$section) }}
                        </button>
                    @endforeach
                </div>

                <div class="mt-4 rounded-lg border border-[#778da9]/20 p-4 text-sm">
                    <div x-show="tab === 'directions'" class="space-y-3">
                        <div>
                            <h3 class="font-semibold">{{ __('site.products.dosage') }}</h3>
                            <p dir="auto">{{ $translation['value'] ?? $product->value }}</p>
                        </div>
                        <div>
                            <h3 class="font-semibold">{{ __('site.products.method') }}</h3>
                            <div dir="auto">{!! $translation['howto'] ?? $product->howto !!}</div>
                        </div>
                    </div>
                    <div x-show="tab === 'benefits'" x-cloak dir="auto">{!! $translation['benefits'] ?? $product->benefits !!}</div>
                    <div x-show="tab === 'safety'" x-cloak dir="auto">{!! $translation['safety'] ?? $product->safety !!}</div>
                    <div x-show="tab === 'specifications'" x-cloak class="overflow-x-auto">
                        <table class="w-full text-start">
                            <tbody class="divide-y divide-[#778da9]/20">
                                @foreach ($product->attributes as $attribute)
                                    <tr>
                                        <th scope="row" class="p-2 text-start" dir="auto">{{ $attributeTranslations[$attribute->id]['name'] ?? $attribute->name }}</th>
                                        <td class="p-2" dir="auto">{{ $valueTranslations[$attribute->pivot->value_id]['value'] ?? $attribute->pivot->value->value }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section>
                <h3 class="font-semibold mb-2">{{ __('site.products.notes') }}</h3>
                <dl class="grid gap-3 sm:grid-cols-3 text-sm">
                    <div>
                        <dt class="font-semibold">{{ __('site.products.storage') }}</dt>
                        <dd dir="auto">{{ $translation['environment'] ?? $product->environment }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold">{{ __('site.products.shelf_life') }}</dt>
                        <dd dir="auto">{{ $translation['exprationtime'] ?? $product->exprationtime }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold">{{ __('site.products.packaging') }}</dt>
                        <dd dir="auto">{{ $translation['bag'] ?? $product->bag }}</dd>
                    </div>
                </dl>
            </section>

            <div class="border-t border-[#778da9]/20 pt-6">
                <p class="font-semibold">{{ __('site.products.contact', ['product' => $productTitle]) }}</p>
                <p class="mt-2">
                    {{ __('site.common.phone') }}
                    <a href="tel:07136470048" dir="ltr" class="text-[#415a77] hover:underline">07136470048 - 9</a>
                </p>
            </div>
        </div>
    </article>
@endsection
