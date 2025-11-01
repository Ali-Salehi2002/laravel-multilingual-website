<?php

namespace App\Http\Controllers\Admin\Machin;

use App\Http\Controllers\Controller;
use App\Models\TruckMixerInspection;
use App\Models\Machinery;
use App\Models\InspectionChecklistItem;
use App\Models\InspectionItemResponse;
use Illuminate\Http\Request;
use Morilog\Jalali\CalendarUtils;

class TruckMixerInspectionController extends Controller
{
    public function index()
    {
        $inspections = TruckMixerInspection::with('machinery', 'user')->latest()->paginate(15);
        return view('admin.truck-mixer-inspections.index', compact('inspections'));
    }

    public function create()
    {
        $machineries = \App\Models\Machinery::all(['id', 'name']);
        $items = \App\Models\InspectionChecklistItem::where('is_active', true)
                    ->orderBy('item_number')
                    ->get();

        return view('admin.truck-mixer-inspections.create', compact('machineries', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'machinery_id' => 'required|exists:machineries,id',
            'inspection_date' => 'required|date',
            'responses' => 'array',
        ]);

        // ✅ Convert Jalali to Gregorian manually
        $parts = explode('/', $request->inspection_date);
        if (count($parts) !== 3) {
            return back()->withErrors(['inspection_date' => 'فرمت تاریخ نامعتبر است'])->withInput();
        }

        [$jy, $jm, $jd] = $parts;
        [$gy, $gm, $gd] = \Morilog\Jalali\CalendarUtils::toGregorian((int)$jy, (int)$jm, (int)$jd);
        $inspectionDate = \Carbon\Carbon::create($gy, $gm, $gd)->startOfDay();

        
        $inspection = TruckMixerInspection::create([
            'machinery_id' => $request->machinery_id,
            'inspection_date' => $inspectionDate->toDateString(),
            'user_id' => auth()->user()->id,
        ]);

        if ($request->has('items')) {
            foreach ($request->items as $itemId => $responseData) {
                InspectionItemResponse::create([
                    'truck_mixer_inspection_id' => $inspection->id,
                    'inspection_checklist_item_id' => $itemId,
                    'is_checked' => isset($responseData['is_checked']) ? (bool)$responseData['is_checked'] : false,
                    'description' => $responseData['description'] ?? null,
                ]);
            }
        }

        return redirect()->route('truck-mixer-inspections.index')
            ->with('success', 'بازرسی با موفقیت ثبت شد.');
    }


    public function show(TruckMixerInspection $truckMixerInspection)
    {
        $truckMixerInspection->load(['items.checklistItem', 'machinery', 'user']);
        return view('admin.truck-mixer-inspections.show', compact('truckMixerInspection'));
    }

    public function edit(TruckMixerInspection $truckMixerInspection)
    {
        // Get all machineries (id and name)
        $machineries = Machinery::all(['id', 'name']);
        
        // Load the relationships needed in the form
        $truckMixerInspection->load('items.checklistItem', 'machinery');

        // Get all active checklist items ordered by item_number
        $items = InspectionChecklistItem::where('is_active', true)
                    ->orderBy('item_number')
                    ->get();

        // Pass all necessary data to the edit view
        return view('admin.truck-mixer-inspections.edit', compact('truckMixerInspection', 'machineries', 'items'));
    }


    public function update(Request $request, TruckMixerInspection $truckMixerInspection)
    {
        $request->validate([
            'machinery_id' => 'required|exists:machineries,id',
            'inspection_date' => 'required|date',
            'responses' => 'array',
        ]);

        // ✅ Convert Jalali to Gregorian manually
        $parts = explode('/', $request->inspection_date);
        if (count($parts) !== 3) {
            return back()->withErrors(['inspection_date' => 'فرمت تاریخ نامعتبر است'])->withInput();
        }

        [$jy, $jm, $jd] = $parts;
        [$gy, $gm, $gd] = \Morilog\Jalali\CalendarUtils::toGregorian((int)$jy, (int)$jm, (int)$jd);
        $inspectionDate = \Carbon\Carbon::create($gy, $gm, $gd)->startOfDay();

        
        $truckMixerInspection->update([
            'machinery_id' => $request->machinery_id,
            'inspection_date' => $inspectionDate->toDateString(),
        ]);

        if ($request->has('items')) {
            foreach ($request->items as $itemId => $responseData) {
                $truckMixerInspection->items()
                    ->updateOrCreate(
                        ['inspection_checklist_item_id' => $itemId],
                        [
                            'is_checked' => isset($responseData['is_checked']) ? (bool)$responseData['is_checked'] : false,
                            'description' => $responseData['description'] ?? null,
                        ]
                    );
            }
        }

        return redirect()->route('truck-mixer-inspections.index')
            ->with('success', 'بازرسی با موفقیت ویرایش شد.');
    }


    public function destroy(TruckMixerInspection $truckMixerInspection)
    {
        $truckMixerInspection->delete();
        return redirect()->route('truck-mixer-inspections.index')
                         ->with('success', 'Inspection deleted successfully.');
    }
}
