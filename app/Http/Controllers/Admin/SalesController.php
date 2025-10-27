<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductForSale;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Morilog\Jalali\Jalalian;
use Kavenegar;

class SalesController extends Controller
{ 
    public function __construct()
    {
        // Only users with 'See-sales-opportunities' can access index/show
        $this->middleware('can:See-sales-opportunities')->only(['index', 'show']);
        
        // Only users with 'Create-sales-opportunities' can access create/store
        $this->middleware('can:Create-sales-opportunities')->only(['create', 'store','followupsCreate','followupsStore']);

        // Only users with 'Edit-sales-opportunities' can access edit/update
        $this->middleware('can:Edit-sales-opportunities')->only(['edit', 'update']);

        // Only users with 'Eliminate-sales-opportunities' can access destroy
        $this->middleware('can:Eliminate-sales-opportunities')->only(['destroy']);
        
        $this->middleware('can:final-sales-opportunities')->only(['finalResult', 'updateFinalResult']);
    }


    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $reasons = \App\Models\Sale::whereNotNull('reason')
            ->distinct()
            ->pluck('reason');

        $query = Sale::query()
            ->with(['products', 'followUps']);

        // Filter by final_result
        if ($request->filled('final_result')) {
            if (in_array($request->final_result, ['lost', 'sold'])) {
                $query->where('final_result', $request->final_result);
            }
        } else {
            $query->whereNull('final_result');
        }

        // Add the latest follow-up date
        $query->withMax('followUps', 'next_followup_date');

        // Sort by the "closest upcoming date" (next_followup_date or next_negotiation_date)
        $query->orderByRaw('
            COALESCE(follow_ups_max_next_followup_date, next_negotiation_date) ASC
        ');  

        // Paginate
        $sales = $query->paginate(10);

        return view('admin.sales-opportunities.sales.all', compact('sales','reasons'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = ProductForSale::all(); 
        $reasons = \App\Models\Sale::whereNotNull('reason')
            ->distinct()
            ->pluck('reason');

        return view('admin.sales-opportunities.sales.create', compact('products', 'reasons'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {   
        // Format dates
        if ($request->filled('negotiation_date')) {
            $request->merge([
                'negotiation_date' => Jalalian::fromFormat('Y/m/d', $request->negotiation_date)
                    ->toCarbon()
                    ->format('Y-m-d'),
            ]);
        }

        if ($request->filled('next_negotiation_date')) {
            $request->merge([
                'next_negotiation_date' => Jalalian::fromFormat('Y/m/d', $request->next_negotiation_date)
                    ->toCarbon()
                    ->format('Y-m-d'),
            ]);
        }

        // Filter out empty product rows
        $requestedProducts = array_filter($request->requested_products ?? []);

        // Validate
        $data = $request->validate([
            'company_name' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'negotiation_start' => 'nullable|string|max:500',
            'main_negotiation' => 'nullable|string',
            'negotiation_date' => [
                'required',
                'date',
                'after_or_equal:' . now()->subDays(2)->toDateString(),
                'before_or_equal:' . now()->toDateString()
            ],
            'next_negotiation_date' => ['nullable','date','after_or_equal:negotiation_date'],
            'total_price' => 'nullable|numeric',

            // New: validate responsibles
            'responsibles' => 'required|array|min:1',
            'responsibles.*.responsible_name' => 'required|string|max:255',
            'responsibles.*.phone' => 'required|string|max:20',

            'requested_products'   => 'nullable|array',
            'requested_products.*' => 'nullable|exists:product_for_sales,id',
            'volume_type'          => 'nullable|array',
            'volume_type.*'        => 'nullable|string',
            'volume'               => 'nullable|array',
            'volume.*'             => 'nullable|numeric',
            'unit_price'           => 'nullable|array',
            'unit_price.*'         => 'nullable|numeric',

            'followups' => 'array',
        ]);

        // Create the sale (exclude responsibles from mass assignment)
        $saleData = collect($data)->except('responsibles')->toArray();
        $sale = auth()->user()->sales()->create($saleData);

        // Attach products
        foreach ($requestedProducts as $index => $productId) {
            $sale->products()->create([
                'requested_product' => $productId,
                'volume_type' => $request->volume_type[$index] ?? null,
                'volume' => $request->volume[$index] ?? 0,
                'unit_price' => $request->unit_price[$index] ?? 0,
            ]);
        }

        // Attach followups
        foreach ($request->followups ?? [] as $followup) {
            if ($followup) {
                $sale->followups()->create([
                    'followup_text' => $followup,
                ]);
            }
        }

        // Attach responsibles
        foreach ($data['responsibles'] as $responsible) {
            $sale->responsibles()->create($responsible);

            // Optional: send SMS per responsible
            try {
                $responsibleName = !empty(trim($responsible['responsible_name']))
                    ? trim($responsible['responsible_name'])
                    : 'نامشخص';

                $message = "سلام {$responsibleName} عزیز\n";
                $message .= "یک فرصت فروش جدید برای شما ثبت شد.\n";
                $message .= "لطفا به پنل مدیریت مراجعه کنید.\n";
                $message .= "پیشرو راه صنعت ساحل";

                Kavenegar::Send(config('kavenegar.sender'), $responsible['phone'], $message);
            } catch (\Exception $e) {
                // ignore or log
            }
        }

        alert()->success('موفق', 'ثبت فرصت فروش با موفقیت انجام شد.');

        return redirect()->route('sales.index');
    }


    /**
     * Display the specified resource.
     */
    public function show(Sale $sale, Request $request)
    {
        $finalResult = $request->input('final_result'); // keep same filter

        // Base query with the same ordering as index
        $baseQuery = \App\Models\Sale::dashboardOrder($finalResult)->pluck('id');

        $ids = $baseQuery->toArray();
        $currentIndex = array_search($sale->id, $ids);

        $prevId = $ids[$currentIndex - 1] ?? null;
        $nextId = $ids[$currentIndex + 1] ?? null;

        $sale->load(['products', 'followUps']);

        return view('admin.sales-opportunities.sales.show', compact('sale', 'prevId', 'nextId', 'finalResult'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        // Load related products and followups
        $sale->load(['products', 'followups']);
        $products = ProductForSale::all();
         $reasons = Sale::whereNotNull('reason')
        ->distinct()
        ->pluck('reason');
        return view('admin.sales-opportunities.sales.edit', compact('sale','products', 'reasons'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Sale $sale)
    {
        // --- Convert Jalali dates to Gregorian ---
        if ($request->filled('negotiation_date')) {
            $request->merge([
                'negotiation_date' => Jalalian::fromFormat('Y/m/d', $request->negotiation_date)
                    ->toCarbon()
                    ->format('Y-m-d')
            ]);
        }

        if ($request->filled('next_negotiation_date')) {
            $request->merge([
                'next_negotiation_date' => Jalalian::fromFormat('Y/m/d', $request->next_negotiation_date)
                    ->toCarbon()
                    ->format('Y-m-d')
            ]);
        }

        // --- Validation ---
        $data = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'negotiation_start' => 'nullable|string|max:500',
            'next_negotiation_date' => ['nullable','date','after_or_equal:negotiation_date'],
            'main_negotiation' => 'nullable|string',
            'final_result' => 'nullable|in:lost,sold',
            'reason' => ['nullable','string','max:500', function($attribute, $value, $fail) use ($request) {
                if ($request->final_result === 'lost' && empty($value)) {
                    $fail('لطفا دلیل را وارد کنید.');
                }
            }],
            'total_price' => 'nullable|numeric',    
            // Multiple responsibles
            'responsibles' => 'required|array|min:1',
            'responsibles.*.responsible_name' => 'required|string|max:255',
            'responsibles.*.phone' => 'required|string|max:20',
            'requested_products'   => 'nullable|array',
            'requested_products.*' => 'nullable|exists:product_for_sales,id',
            'volume_type'          => 'nullable|array',
            'volume_type.*'        => 'nullable|string',
            'volume'               => 'nullable|array',
            'volume.*'             => 'nullable|numeric',
            'unit_price'           => 'nullable|array',
            'unit_price.*'         => 'nullable|numeric',

            'existing_followups' => 'array',
        ]);

        // --- Assign current user ---
        $data['user_id'] = auth()->user()->id;

        // --- Update the main sale record ---
        $sale->update($data);

        // --- Update products ---
        $sale->products()->delete();
        foreach ($request->requested_products as $index => $productId) {
            if ($productId) {
                $sale->products()->create([
                    'requested_product' => $productId,
                    'volume_type' => $request->volume_type[$index] ?? null,
                    'volume' => $request->volume[$index] ?? null,
                    'unit_price' => $request->unit_price[$index] ?? 0,
                ]);
            }
        }

       // --- Update followups (existing ones only) ---
        if ($request->has('existing_followups')) {
            foreach ($request->existing_followups as $index => $f) {

                // find existing followup by id
                $followup = $sale->followUps()->find($f['id'] ?? 0);
                if (! $followup) {
                    // skip rows without a matching DB followup
                    continue;
                }

                $followupData = [];

                // convert Jalali next_followup_date to Gregorian Y-m-d (if provided)
                if (isset($f['next_followup_date']) && trim($f['next_followup_date']) !== '') {
                    try {
                        $nextCarbon = Jalalian::fromFormat('Y/m/d', $f['next_followup_date'])->toCarbon();
                        $followupData['next_followup_date'] = $nextCarbon->format('Y-m-d');
                    } catch (\Exception $e) {
                        // invalid jalali date format => validation error for this field
                        throw ValidationException::withMessages([
                            "existing_followups.{$index}.next_followup_date" => 'فرمت تاریخ پیگیری بعدی نامعتبر است.'
                        ]);
                    }
                }

                // followup text (required)
                $followupData['followup_text'] = isset($f['followup_text']) ? trim($f['followup_text']) : '';

                // Basic validation (format + required text)
                $validator = validator($followupData, [
                    'next_followup_date' => ['nullable','date'],
                    'followup_text' => ['required','string','max:1000'],
                ]);

                if ($validator->fails()) {
                    // Throw validation exception with field-specific keys so errors show next to inputs
                    throw new ValidationException($validator);
                }

                // If all good — update the followup
                $followup->update($followupData);
            }
        }

        // --- Update responsibles ---
        $sale->responsibles()->delete(); // remove old responsibles
        foreach ($data['responsibles'] as $responsible) {
            $sale->responsibles()->create($responsible);
        }
    
        alert()->success('موفق', 'ویرایش فرصت فروش با موفقیت انجام شد.');

        return redirect()->route('sales.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        // delete related products and followups first
        $sale->products()->delete();
        $sale->followups()->delete();

        // delete sale
        $sale->delete();  

        alert()->success('موفق', 'حذف فرصت فروش با موفقیت انجام شد.');

        return redirect()->route('sales.index');
    }
    public function followupsCreate(Sale $sale)
        {
            return view('admin.sales-opportunities.sales.followups', compact('sale'));
        }

    // Store the follow-up
    public function followupsStore(Request $request, Sale $sale)
    {
             if ($request->filled('followup_date')) {
                $request->merge([
                    'followup_date' => Jalalian::fromFormat('Y/m/d', $request->followup_date)
                                                ->toCarbon()
                                                ->format('Y-m-d'),
                ]);
            }

            if ($request->filled('next_followup_date')) {
                $request->merge([
                    'next_followup_date' => Jalalian::fromFormat('Y/m/d', $request->next_followup_date)
                                                    ->toCarbon()
                                                    ->format('Y-m-d'),
                ]);
            }

            // Validate request
            $data = $request->validate([
                'followup_date' => ['required', 'date', 'after_or_equal:' . now()->subDays(2)->toDateString(), 'before_or_equal:' . now()->toDateString()],
                'next_followup_date' => ['nullable', 'date', 'after_or_equal:followup_date'],
                'followup_text' => ['required', 'string', 'max:1000'],
            ]);

            // Add the logged-in user ID
            $data['user_id'] = auth()->user()->id;

            // Save the follow-up
            $sale->followUps()->create($data);

            alert()->success('موفق', 'ایجاد پیگیری فرصت فروش با موفقیت انجام شد.');

           return redirect()->route('sales.index');
    }

    public function finalResult(Sale $sale)
    {
            $reasons = \App\Models\Sale::whereNotNull('reason')
            ->distinct()
            ->pluck('reason');

            return view('admin.sales-opportunities.sales.final', compact('sale', 'reasons'));
    }

    public function updateFinalResult(Request $request, Sale $sale)
        {
            $data = $request->validate([
                'final_result' => 'required|in:lost,sold',
                'reason' => ['nullable','string','max:255', function($attribute, $value, $fail) use ($request){
                    if($request->final_result === 'lost' && empty($value)){
                        $fail('لطفا دلیل را وارد کنید.');
                    }
                }],
                'total_price' => 'nullable|numeric'
            ]);

            $sale->update($data);

            alert()->success('موفق', ' اعلام نتیجه نهایی با موفقیت انجام شد.');

          return redirect()->route('sales.index');
        }

    public function letter(Sale $sale)
    {
        $responsible = $sale->responsibles()->firstOrFail();

        return view('admin.sales-opportunities.sales.letter', compact('sale', 'responsible'));
    }

}
