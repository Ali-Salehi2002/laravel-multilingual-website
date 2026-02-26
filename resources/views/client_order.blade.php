@extends('layouts.app')

@section('content')
<div dir="rtl" class="font-[vazirmatn,Vazirmatn,sans-serif]">

    {{-- ===== BREADCRUMB ===== --}}
    <section class="relative py-16 bg-[#1b263b] overflow-hidden">
        <img src="{{ asset('img/breadcrumbs-bg.webp') }}"
             alt=""
             aria-hidden="true"
             class="absolute inset-0 w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-[#1b263b]/80"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-2xl sm:text-3xl font-bold text-[#e0e1dd] mb-2">فرم ثبت سفارش</h1>
            <nav class="flex items-center justify-center gap-2 text-sm text-[#778da9]">
                <a href="{{ url('/') }}" class="hover:text-[#e0e1dd] transition-colors">خانه</a>
                <span>/</span>
                <span class="text-[#e0e1dd]">فرم ثبت سفارش</span>
            </nav>
        </div>
    </section>

    {{-- ===== CLIENT ORDER FORM ===== --}}
    <section class="py-12 sm:py-16 bg-[#e0e1dd]">
        <div class="max-w-3xl mx-auto px-6">
            <div class="bg-white rounded-xl shadow-xl border border-[#778da9]/10 overflow-hidden">
                <div class="p-6 sm:p-8">
                    <h2 class="text-xl sm:text-2xl font-bold text-[#1b263b] text-center mb-8">ثبت سفارش مشتری</h2>

                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-lg bg-[#1b263b]/10 border border-[#415a77]/30 text-[#1b263b] text-center font-medium">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('client_orders.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-[#1b263b] mb-2">نام <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                       class="w-full px-3 py-2 text-sm rounded-lg border transition-colors
                                              @error('name') border-red-500 bg-red-50/50 @else border-[#778da9]/30 focus:border-[#415a77] @enderror
                                              focus:outline-none focus:ring-2 focus:ring-[#415a77]/20">
                                @error('name')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="company_name" class="block text-sm font-medium text-[#1b263b] mb-2">نام شرکت</label>
                                <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}"
                                       class="w-full px-3 py-2 text-sm rounded-lg border border-[#778da9]/30 focus:border-[#415a77] focus:outline-none focus:ring-2 focus:ring-[#415a77]/20 transition-colors
                                              @error('company_name') border-red-500 bg-red-50/50 @enderror">
                                @error('company_name')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="phone_number" class="block text-sm font-medium text-[#1b263b] mb-2">شماره تلفن <span class="text-red-500">*</span></label>
                                <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required dir="ltr"
                                       class="w-full px-3 py-2 text-sm rounded-lg border transition-colors text-left
                                              @error('phone_number') border-red-500 bg-red-50/50 @else border-[#778da9]/30 focus:border-[#415a77] @enderror
                                              focus:outline-none focus:ring-2 focus:ring-[#415a77]/20">
                                @error('phone_number')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="product_name" class="block text-sm font-medium text-[#1b263b] mb-2">نام محصول <span class="text-red-500">*</span></label>
                                <select id="product_name" name="product_name" required
                                        class="w-full px-3 py-2 text-sm rounded-lg border transition-colors
                                               @error('product_name') border-red-500 bg-red-50/50 @else border-[#778da9]/30 focus:border-[#415a77] @enderror
                                               focus:outline-none focus:ring-2 focus:ring-[#415a77]/20">
                                    <option value="">انتخاب کنید...</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" {{ old('product_name') == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('product_name')
                                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="volume" class="block text-sm font-medium text-[#1b263b] mb-2">مقدار/حجم</label>
                            <input type="text" id="volume" name="volume" value="{{ old('volume') }}"
                                   class="w-full md:max-w-xs px-3 py-2 text-sm rounded-lg border border-[#778da9]/30 focus:border-[#415a77] focus:outline-none focus:ring-2 focus:ring-[#415a77]/20 transition-colors
                                          @error('volume') border-red-500 bg-red-50/50 @enderror">
                            @error('volume')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-8">
                            <label for="description" class="block text-sm font-medium text-[#1b263b] mb-2">توضیحات</label>
                            <textarea id="description" name="description" rows="4"
                                      class="w-full px-3 py-2 text-sm rounded-lg border border-[#778da9]/30 focus:border-[#415a77] focus:outline-none focus:ring-2 focus:ring-[#415a77]/20 transition-colors resize-none
                                             @error('description') border-red-500 bg-red-50/50 @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full py-4 px-6 bg-[#1b263b] text-[#e0e1dd] font-semibold rounded-lg
                                       hover:bg-[#0d1b2a] active:scale-[0.99] transition-all duration-150 shadow-md hover:shadow-lg">
                            ثبت سفارش
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
