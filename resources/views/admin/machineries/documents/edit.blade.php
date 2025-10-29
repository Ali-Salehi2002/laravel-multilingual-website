@component('admin.layouts.content', ['title' => 'ویرایش مدرک', 'breadcrumbs' => [
    ['label' => 'ماشین آلات', 'url' => route('machineries.section')],
    ['label' => 'مدیریت مدارک', 'url' => route('machineries.documents.all')],
    ['label' => $machinery->name, 'url' => route('machineries.documents.index', $machinery->id)],
    ['label' => 'ویرایش مدرک']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-3xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-4 py-3 border border-gray-200 mb-4">
            <h1 class="text-lg font-bold text-gray-800">ویرایش مدرک: {{ $document->document_name }}</h1>
            <p class="text-sm text-gray-500 mt-1">ماشین: {{ $machinery->name }} - پلاک: {{ $machinery->plate }}</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <form action="{{ route('machineries.documents.update', [$machinery->id, $document->id]) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Document Name -->
                    <div>
                        <label for="document_name" class="block text-sm font-bold text-gray-700 mb-2">
                            نام مدرک <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="document_name" 
                               id="document_name" 
                               list="documentTypes"
                               class="shadow-sm border border-gray-300 rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('document_name') border-red-500 @enderror" 
                               value="{{ old('document_name', $document->document_name) }}"
                               required>
                        <datalist id="documentTypes">
                            @foreach($documentTypes as $type)
                                <option value="{{ $type }}">
                            @endforeach
                        </datalist>
                        @error('document_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Document Place -->
                    <div>
                        <label for="document_place_id" class="block text-sm font-bold text-gray-700 mb-2">
                            محل نگهداری
                        </label>
                        <select name="document_place_id" 
                                id="document_place_id"
                                class="shadow-sm border border-gray-300 rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('document_place_id') border-red-500 @enderror">
                            <option value="">انتخاب کنید</option>
                            @foreach($documentPlaces as $place)
                                <option value="{{ $place->id }}" {{ old('document_place_id', $document->document_place_id) == $place->id ? 'selected' : '' }}>
                                    {{ $place->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('document_place_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="notes" class="block text-sm font-bold text-gray-700 mb-2">
                            یادداشت
                        </label>
                        <textarea name="notes" 
                                  id="notes" 
                                  rows="4"
                                  class="shadow-sm border border-gray-300 rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('notes') border-red-500 @enderror">{{ old('notes', $document->notes) }}</textarea>
                        @error('notes')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-3 pt-4 border-t">
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white font-medium rounded-lg transition-colors duration-200">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            به‌روزرسانی
                        </button>
                        <a href="{{ route('machineries.documents.index', $machinery->id) }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium rounded-lg transition-colors duration-200">
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            انصراف
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endcomponent

