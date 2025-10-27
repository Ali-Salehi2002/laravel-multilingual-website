<?php

namespace App\Http\Controllers\Admin\Daily;

use App\Http\Controllers\Controller;
use App\Models\CompressorTankerPerformance;
use App\Models\DailyInputMaterial;
use App\Models\DailyReport;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\CalendarUtils;

class DailyInputMaterialController extends Controller
{ 
    public function index()
    {
        $reports = \App\Models\DailyReport::withCount(['dailyInputMaterials', 'compressorTankerPerformances'])
            ->where(function($q) {
                $q->whereHas('dailyInputMaterials')
                ->orWhereHas('compressorTankerPerformances');
            })
            ->orderBy('report_date', 'desc')
            ->paginate(15);

        return view('admin.daily-sales.daily_input_materials.index', compact('reports'));
    }

    public function create()
    {
        $reports = DailyReport::latest()->get();
        $suppliers = Supplier::all();
        return view('admin.daily-sales.daily_input_materials.create', compact('reports', 'suppliers'));
    }

    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'report_date' => 'required|string', // Jalali date from date picker

            // Daily Input Material
            'materials.*.supplier_id' => 'required|exists:suppliers,id',
            'materials.*.unit' => 'required|string|max:50',
            'materials.*.service_1' => 'nullable|string|max:255',
            'materials.*.nakhl_taqi_1' => 'nullable|numeric',
            'materials.*.shirino_1' => 'nullable|numeric',

            // Compressor Tanker
            'compressor.*.compressor_tanker' => 'nullable|string|max:255',
            'compressor.*.service_2' => 'nullable|numeric',
            'compressor.*.quantity' => 'nullable|numeric',
            'compressor.*.nakhl_taqi_2' => 'nullable|numeric',
            'compressor.*.shirino_2' => 'nullable|numeric',
        ]);

        // Convert Jalali date to Gregorian
        $parts = explode('/', $request->report_date);
        if (count($parts) !== 3) {
            return back()->withErrors(['report_date' => 'فرمت تاریخ نامعتبر است'])->withInput();
        }

        [$jy, $jm, $jd] = $parts;
        [$gy, $gm, $gd] = \Morilog\Jalali\CalendarUtils::toGregorian((int)$jy, (int)$jm, (int)$jd);
        $reportDate = \Carbon\Carbon::create($gy, $gm, $gd)->startOfDay();

        // Ensure DailyReport exists
        $dailyReport = \App\Models\DailyReport::firstOrCreate([
            'report_date' => $reportDate->toDateString()
        ]);

        // Store Daily Input Materials
        foreach ($request->materials as $material) {
            \App\Models\DailyInputMaterial::create([
                'daily_report_id' => $dailyReport->id,
                'user_id' => auth()->user()->id,
                'supplier_id' => $material['supplier_id'],
                'unit' => $material['unit'],
                'service_1' => $material['service_1'] ?? null,
                'nakhl_taqi_1' => $material['nakhl_taqi_1'] ?? 0,
                'shirino_1' => $material['shirino_1'] ?? 0,
            ]);
        }

        // Store Compressor Tanker Performance
        if ($request->compressor) {
            foreach ($request->compressor as $comp) {
                \App\Models\CompressorTankerPerformance::create([
                    'daily_report_id' => $dailyReport->id,
                    'compressor_tanker' => $comp['compressor_tanker'] ?? null,
                    'service_2' => $comp['service_2'] ?? 0,
                    'quantity' => $comp['quantity'] ?? 0,
                    'nakhl_taqi_2' => $comp['nakhl_taqi_2'] ?? 0,
                    'shirino_2' => $comp['shirino_2'] ?? 0,
                ]);
            }
        }

        return redirect()->route('daily-input-materials.index')
            ->with('success', 'ثبت موفقیت‌آمیز انجام شد.');
    }


    public function show($daily_report_id)
    {
        $materials = DailyInputMaterial::where('daily_report_id', $daily_report_id)->with('supplier')->get();
        $compressors = CompressorTankerPerformance::where('daily_report_id', $daily_report_id)->get();

        return view('admin.daily-sales.daily_input_materials.show', compact('materials', 'compressors'));
    }

    public function edit($id)
    {
        $dailyReport = DailyReport::findOrFail($id);

        // fetch related rows
        $materials = DailyInputMaterial::where('daily_report_id', $dailyReport->id)->get();
        $compressors = CompressorTankerPerformance::where('daily_report_id', $dailyReport->id)->get();

        // suppliers for select
        $suppliers = Supplier::orderBy('name')->get();

        return view('admin.daily-sales.daily_input_materials.edit', compact('dailyReport', 'materials', 'compressors', 'suppliers'));
    }

    public function update(Request $request, $id)
    {
        // validate incoming data
        $request->validate([
            'report_date' => 'required|string',

            // materials validation
            'materials' => 'nullable|array',
            'materials.*.id' => 'nullable|integer|exists:daily_input_materials,id',
            'materials.*.supplier_id' => 'required_with:materials.*|exists:suppliers,id',
            'materials.*.unit' => 'required_with:materials.*|string|max:50',
            'materials.*.service_1' => 'nullable|string|max:255',
            'materials.*.nakhl_taqi_1' => 'nullable|numeric',
            'materials.*.shirino_1' => 'nullable|numeric',
            'materials.*.quantity' => 'nullable|numeric', // <-- ADDED: quantity for materials

            // compressor validation
            'compressor' => 'nullable|array',
            'compressor.*.id' => 'nullable|integer|exists:compressor_tanker_performances,id',
            'compressor.*.compressor_tanker' => 'nullable|string|max:255',
            'compressor.*.service_2' => 'nullable|numeric',
            'compressor.*.quantity' => 'nullable|numeric',
            'compressor.*.nakhl_taqi_2' => 'nullable|numeric',
            'compressor.*.shirino_2' => 'nullable|numeric',

            // deleted ids (optional)
            'materials_deleted' => 'nullable|array',
            'materials_deleted.*' => 'integer|exists:daily_input_materials,id',
            'compressor_deleted' => 'nullable|array',
            'compressor_deleted.*' => 'integer|exists:compressor_tanker_performances,id',
        ]);

        // find original report (the one we are editing)
        $originalReport = DailyReport::findOrFail($id);

        // convert Jalali date -> Gregorian
        $parts = explode('/', $request->report_date);
        if (count($parts) !== 3) {
            return back()->withErrors(['report_date' => 'فرمت تاریخ نامعتبر است'])->withInput();
        }
        [$jy, $jm, $jd] = $parts;
        [$gy, $gm, $gd] = CalendarUtils::toGregorian((int)$jy, (int)$jm, (int)$jd);
        $reportDate = Carbon::create($gy, $gm, $gd)->startOfDay();

        // ensure daily report for the (possibly new) date
        $newDailyReport = DailyReport::firstOrCreate([
            'report_date' => $reportDate->toDateString(),
        ]);

        DB::beginTransaction();
        try {
            // deletions...
            if ($request->filled('materials_deleted')) {
                $toDeleteMaterials = array_map('intval', $request->input('materials_deleted'));
                DailyInputMaterial::whereIn('id', $toDeleteMaterials)
                    ->where('daily_report_id', $originalReport->id)
                    ->delete();
            }

            if ($request->filled('compressor_deleted')) {
                $toDeleteCompressors = array_map('intval', $request->input('compressor_deleted'));
                CompressorTankerPerformance::whereIn('id', $toDeleteCompressors)
                    ->where('daily_report_id', $originalReport->id)
                    ->delete();
            }

            // upsert materials (update if id present, otherwise create)
            if ($request->filled('materials')) {
                foreach ($request->input('materials') as $matData) {
                    // normalize numeric values
                    $nakhl = isset($matData['nakhl_taqi_1']) ? (float)$matData['nakhl_taqi_1'] : 0;
                    $shirino = isset($matData['shirino_1']) ? (float)$matData['shirino_1'] : 0;
                    $quantity = isset($matData['quantity']) ? (float)$matData['quantity'] : 0; // <-- ADDED: capture quantity

                    if (!empty($matData['id'])) {
                        // update existing (only if it belonged to original report or already to new report)
                        $material = DailyInputMaterial::where('id', $matData['id'])
                            ->where(function($q) use ($originalReport, $newDailyReport, $matData) {
                                $q->where('daily_report_id', $originalReport->id)
                                ->orWhere('daily_report_id', $newDailyReport->id);
                            })->first();

                        if ($material) {
                            $material->update([
                                'daily_report_id' => $newDailyReport->id,
                                'user_id' => auth()->user()->id,
                                'supplier_id' => $matData['supplier_id'],
                                'unit' => $matData['unit'],
                                'service_1' => $matData['service_1'] ?? null,
                                'nakhl_taqi_1' => $nakhl,
                                'shirino_1' => $shirino,
                                'quantity' => $quantity, // <-- ADDED: update quantity
                            ]);
                        } else {
                            // fallback: create as new under new report
                            DailyInputMaterial::create([
                                'daily_report_id' => $newDailyReport->id,
                                'user_id' => auth()->user()->id,
                                'supplier_id' => $matData['supplier_id'],
                                'unit' => $matData['unit'],
                                'service_1' => $matData['service_1'] ?? null,
                                'nakhl_taqi_1' => $nakhl,
                                'shirino_1' => $shirino,
                                'quantity' => $quantity, // <-- ADDED: create with quantity
                            ]);
                        }
                    } else {
                        // create new
                        DailyInputMaterial::create([
                            'daily_report_id' => $newDailyReport->id,
                            'user_id' => Auth::id(),
                            'supplier_id' => $matData['supplier_id'],
                            'unit' => $matData['unit'],
                            'service_1' => $matData['service_1'] ?? null,
                            'nakhl_taqi_1' => $nakhl,
                            'shirino_1' => $shirino,
                            'quantity' => $quantity, // <-- ADDED: create with quantity
                        ]);
                    }
                }
            }

            // upsert compressor rows (unchanged except kept here for completeness)
            if ($request->filled('compressor')) {
                foreach ($request->input('compressor') as $compData) {
                    $nakhl2 = isset($compData['nakhl_taqi_2']) ? (float)$compData['nakhl_taqi_2'] : 0;
                    $shirino2 = isset($compData['shirino_2']) ? (float)$compData['shirino_2'] : 0;
                    $compQuantity = isset($compData['quantity']) ? (float)$compData['quantity'] : 0;

                    if (!empty($compData['id'])) {
                        $comp = CompressorTankerPerformance::where('id', $compData['id'])
                            ->where(function($q) use ($originalReport, $newDailyReport) {
                                $q->where('daily_report_id', $originalReport->id)
                                ->orWhere('daily_report_id', $newDailyReport->id);
                            })->first();

                        if ($comp) {
                            $comp->update([
                                'daily_report_id' => $newDailyReport->id,
                                'compressor_tanker' => $compData['compressor_tanker'] ?? null,
                                'service_2' => isset($compData['service_2']) ? (float)$compData['service_2'] : 0,
                                'quantity' => $compQuantity,
                                'nakhl_taqi_2' => $nakhl2,
                                'shirino_2' => $shirino2,
                            ]);
                        } else {
                            CompressorTankerPerformance::create([
                                'daily_report_id' => $newDailyReport->id,
                                'compressor_tanker' => $compData['compressor_tanker'] ?? null,
                                'service_2' => isset($compData['service_2']) ? (float)$compData['service_2'] : 0,
                                'quantity' => $compQuantity,
                                'nakhl_taqi_2' => $nakhl2,
                                'shirino_2' => $shirino2,
                            ]);
                        }
                    } else {
                        CompressorTankerPerformance::create([
                            'daily_report_id' => $newDailyReport->id,
                            'compressor_tanker' => $compData['compressor_tanker'] ?? null,
                            'service_2' => isset($compData['service_2']) ? (float)$compData['service_2'] : 0,
                            'quantity' => $compQuantity,
                            'nakhl_taqi_2' => $nakhl2,
                            'shirino_2' => $shirino2,
                        ]);
                    }
                }
            }

            // cleanup original report if empty
            if ($originalReport->id !== $newDailyReport->id) {
                $remainingMaterials = DailyInputMaterial::where('daily_report_id', $originalReport->id)->exists();
                $remainingCompressors = CompressorTankerPerformance::where('daily_report_id', $originalReport->id)->exists();

                if (! $remainingMaterials && ! $remainingCompressors) {
                    $originalReport->delete();
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            // log and return a friendly error
            \Log::error('DailyInputMaterials update failed: '.$e->getMessage(), ['report_id'=>$id, 'user'=>auth()->id()]);
            return back()->withErrors(['general' => 'عملیات با خطا مواجه شد. لطفاً مجدداً تلاش کنید.'])->withInput();
        }

        return redirect()->route('daily-input-materials.index')->with('success', 'به‌روزرسانی با موفقیت انجام شد.');
    }

}
