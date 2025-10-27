@component('admin.layouts.content', ['title' => 'ویرایش بازرسی تراک میکسر', 'breadcrumbs' => [
    ['label' => 'ماشین آلات و تجهیزات', 'url' => route('machineries.section')],
    ['label' => 'بازرسی تراک میکسر', 'url' => route('truck-mixer-inspections.index')],
    ['label' => 'ویرایش']
]])

<div class="min-h-screen bg-gray-50 py-2 sm:py-4 px-2 sm:px-3" dir="rtl">
    <div class="max-w-5xl mx-auto">
        
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm px-3 py-2.5 sm:px-4 sm:py-3 border border-gray-200 mb-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-600 text-white rounded-lg p-1.5 sm:p-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-bold text-gray-800">ویرایش بازرسی تراک میکسر</h1>
                        <p class="text-xs text-gray-500 hidden sm:block">ویرایش چک لیست</p>
                    </div>
                </div>
                
                <a href="{{ route('truck-mixer-inspections.show', $truckMixerInspection->id) }}" 
                   class="inline-flex items-center gap-1.5 px-2.5 py-1.5 sm:px-3 sm:py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors text-xs sm:text-sm font-medium">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>بازگشت</span>
                </a>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('truck-mixer-inspections.update', $truckMixerInspection->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Basic Information -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3 p-4">
                <h2 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    اطلاعات پایه
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">ماشین آلات *</label>
                        <select name="machinery_id" 
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="">انتخاب کنید...</option>
                            @foreach($machineries as $machinery)
                                <option value="{{ $machinery->id }}" {{ old('machinery_id', $truckMixerInspection->machinery_id) == $machinery->id ? 'selected' : '' }}>
                                    {{ $machinery->name }} - {{ $machinery->plate }}
                                </option>
                            @endforeach
                        </select>
                        @error('machinery_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">نام شرکت *</label>
                        <input type="text" 
                               name="company_name" 
                               value="{{ old('company_name', $truckMixerInspection->company_name) }}"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                        @error('company_name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">محل بازدید *</label>
                        <input type="text" 
                               name="inspection_location" 
                               value="{{ old('inspection_location', $truckMixerInspection->inspection_location) }}"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                        @error('inspection_location')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            تاریخ بازدید *
                        </label>
                        <input data-jdp
                               data-jdp-max-date="today"
                               name="inspection_date" 
                               id="inspection_date"
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors bg-gray-50 hover:bg-white text-sm"
                               value="{{ old('inspection_date', \Morilog\Jalali\Jalalian::fromCarbon($truckMixerInspection->inspection_date)->format('Y/m/d')) }}">
                        @error('inspection_date')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Checklist Items -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-3 overflow-hidden">
                <div class="bg-blue-600 px-4 py-3">
                    <h2 class="text-base font-bold text-white flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        موارد بازرسی
                    </h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-16">ردیف</th>
                                <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">شرح</th>
                                <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-24">وضعیت</th>
                                <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-80">توضیحات</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($checklistItems as $item)
                                @php
                                    $response = $truckMixerInspection->inspectionItemResponses->firstWhere('inspection_checklist_item_id', $item->id);
                                @endphp
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-3 py-3 text-center text-sm font-medium text-gray-900">{{ $item->item_number }}</td>
                                    <td class="px-3 py-3 text-sm text-gray-900">{{ $item->item_title }}</td>
                                    <td class="px-3 py-3 text-center">
                                        <label class="inline-flex items-center cursor-pointer">
                                            <input type="checkbox" 
                                                   name="item_{{ $item->id }}_checked" 
                                                   id="item_{{ $item->id }}_checked"
                                                   value="1"
                                                   {{ $response && $response->is_checked ? 'checked' : '' }}
                                                   class="w-5 h-5 text-green-600 border-gray-300 rounded focus:ring-green-500">
                                            <span class="mr-2 text-sm text-gray-600">تایید</span>
                                        </label>
                                    </td>
                                    <td class="px-3 py-3">
                                        <input type="text"
                                               name="item_{{ $item->id }}_description" 
                                               placeholder="توضیحات (اختیاری)"
                                               value="{{ $response ? $response->description : '' }}"
                                               class="w-full px-3 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end gap-2">
                <a href="{{ route('truck-mixer-inspections.show', $truckMixerInspection->id) }}" 
                   class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors text-sm font-medium">
                    انصراف
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors text-sm font-medium">
                    بروزرسانی بازرسی
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Initialize Jalali Datepicker
if (typeof jalaliDatepicker !== 'undefined') {
    jalaliDatepicker.startWatch({ minDate: "attr", maxDate: "attr" });
}
</script>

@endcomponent

