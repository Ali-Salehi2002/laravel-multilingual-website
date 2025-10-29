@component('admin.layouts.content', ['title' => 'ویرایش امانت', 'breadcrumbs' => [
    ['label' => 'ماشین آلات', 'url' => route('machineries.section')],
    ['label' => 'مدیریت مدارک', 'url' => route('machineries.documents.all')],
    ['label' => $machinery->name, 'url' => route('machineries.documents.index', $machinery->id)],
    ['label' => $document->document_name, 'url' => route('machineries.documents.custody.index', [$machinery->id, $document->id])],
    ['label' => 'ویرایش امانت']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-3xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-4 py-3 border border-gray-200 mb-4">
            <h1 class="text-lg font-bold text-gray-800">ویرایش امانت: {{ $document->document_name }}</h1>
            <p class="text-sm text-gray-500 mt-1">امانت به: {{ $custodyRecord->delivered_to }}</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <form action="{{ route('machineries.documents.custody.update', [$machinery->id, $document->id, $custodyRecord->id]) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Delivered To -->
                    <div>
                        <label for="delivered_to" class="block text-sm font-bold text-gray-700 mb-2">
                            تحویل به <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="delivered_to" 
                               id="delivered_to" 
                               class="shadow-sm border border-gray-300 rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('delivered_to') border-red-500 @enderror" 
                               value="{{ old('delivered_to', $custodyRecord->delivered_to) }}"
                               required>
                        @error('delivered_to')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Delivery Date -->
                    <div>
                        <label for="delivery_date" class="block text-sm font-bold text-gray-700 mb-2">
                            تاریخ تحویل <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="delivery_date" 
                               id="delivery_date" 
                               data-jdp
                               class="shadow-sm border border-gray-300 rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-center @error('delivery_date') border-red-500 @enderror" 
                               value="{{ old('delivery_date', \Morilog\Jalali\Jalalian::fromCarbon($custodyRecord->delivery_date)->format('Y/m/d')) }}"
                               required>
                        @error('delivery_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Return Date -->
                    <div>
                        <label for="return_date" class="block text-sm font-bold text-gray-700 mb-2">
                            تاریخ برگشت (اختیاری)
                        </label>
                        <input type="text" 
                               name="return_date" 
                               id="return_date" 
                               data-jdp
                               class="shadow-sm border border-gray-300 rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-center @error('return_date') border-red-500 @enderror" 
                               value="{{ old('return_date', $custodyRecord->return_date ? \Morilog\Jalali\Jalalian::fromCarbon($custodyRecord->return_date)->format('Y/m/d') : '') }}">
                        @error('return_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-bold text-gray-700 mb-2">
                            وضعیت <span class="text-red-500">*</span>
                        </label>
                        <select name="status" 
                                id="status"
                                class="shadow-sm border border-gray-300 rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('status') border-red-500 @enderror"
                                required>
                            <option value="تحویل شده" {{ old('status', $custodyRecord->status) == 'تحویل شده' ? 'selected' : '' }}>تحویل شده</option>
                            <option value="برگشت داده شده" {{ old('status', $custodyRecord->status) == 'برگشت داده شده' ? 'selected' : '' }}>برگشت داده شده</option>
                        </select>
                        @error('status')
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
                                  class="shadow-sm border border-gray-300 rounded-lg w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent @error('notes') border-red-500 @enderror">{{ old('notes', $custodyRecord->notes) }}</textarea>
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
                        <a href="{{ route('machineries.documents.custody.index', [$machinery->id, $document->id]) }}" 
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

<script>
// Jalali Datepicker
if (typeof jalaliDatepicker !== 'undefined') {
    jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "attr" });
}
</script>

@endcomponent

