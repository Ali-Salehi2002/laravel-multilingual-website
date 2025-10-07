<?php

namespace App\Http\Controllers\Admin\Daily;

use App\Http\Controllers\Controller;
use App\Models\CompressorTankerPerformance;
use App\Models\DailyInputMaterial;
use App\Models\DailyReport;
use App\Models\Supplier;
use Illuminate\Http\Request;

class DailyInputMaterialController extends Controller
{ 
    public function index()
    {
        $materials = DailyInputMaterial::with(['dailyReport', 'supplier'])->latest()->paginate(15);
        return view('admin.daily.daily_input_materials.index', compact('materials'));
    }

    public function create()
    {
        $reports = DailyReport::latest()->get();
        $suppliers = Supplier::all();
        return view('admin.daily.daily_input_materials.create', compact('reports', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',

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

        foreach ($request->materials as $material) {
            DailyInputMaterial::create([
                'daily_report_id' => $request->daily_report_id,
                'user_id' => auth()->user()->id,
                'supplier_id' => $material['supplier_id'],
                'unit' => $material['unit'],
                'service_1' => $material['service_1'] ?? null,
                'nakhl_taqi_1' => $material['nakhl_taqi_1'] ?? 0,
                'shirino_1' => $material['shirino_1'] ?? 0,
            ]);
        }

        if ($request->compressor) {
            foreach ($request->compressor as $comp) {
                CompressorTankerPerformance::create([
                    'daily_report_id' => $request->daily_report_id,
                    'compressor_tanker' => $comp['compressor_tanker'] ?? null,
                    'service_2' => $comp['service_2'] ?? 0,
                    'nakhl_taqi_2' => $comp['nakhl_taqi_2'] ?? 0,
                    'shirino_2' => $comp['shirino_2'] ?? 0,
                ]);
            }
        }

        return redirect()->route('daily-input-materials.index')->with('success', 'ثبت موفقیت‌آمیز انجام شد.');
    }

    public function show($daily_report_id)
    {
        $materials = DailyInputMaterial::where('daily_report_id', $daily_report_id)->with('supplier')->get();
        $compressors = CompressorTankerPerformance::where('daily_report_id', $daily_report_id)->get();

        return view('admin.daily.daily_input_materials.show', compact('materials', 'compressors'));
    }

}
