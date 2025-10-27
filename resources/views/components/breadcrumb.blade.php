@props(['items' => []])

@if(count($items) > 0)
<nav class="hidden md:block bg-white rounded-lg shadow-sm border border-gray-200 px-4 py-3 mb-4" aria-label="Breadcrumb" dir="rtl">
    <ol class="inline-flex items-center space-x-1 space-x-reverse md:space-x-2 md:space-x-reverse flex-wrap">
        <!-- Home -->
        <li class="inline-flex items-center">
            <a href="{{ route('admin') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">
                <svg class="w-4 h-4 ml-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                </svg>
                خانه
            </a>
        </li>

        @foreach($items as $index => $item)
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    @if($loop->last)
                        <span class="mr-1 text-sm font-medium text-gray-500 md:mr-2">{{ $item['label'] }}</span>
                    @else
                        <a href="{{ $item['url'] ?? '#' }}" class="mr-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:mr-2 transition-colors">
                            {{ $item['label'] }}
                        </a>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</nav>
@endif

