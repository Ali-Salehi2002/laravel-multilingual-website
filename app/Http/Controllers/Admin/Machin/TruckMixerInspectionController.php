<?php

namespace App\Http\Controllers\Admin\Machin;

use App\Http\Controllers\Controller;
use App\Models\TruckMixerInspection;
use App\Models\InspectionChecklistItem;
use Illuminate\Http\Request;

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
        $validated = $request->validate([
            'machinery_id' => 'required|exists:machineries,id',
            'inspection_date' => 'required|date',
        ]);

        $validated['user_id'] = auth()->id();

        // Create inspection
        $inspection = TruckMixerInspection::create($validated);

        // Auto attach all active checklist items
        $items = InspectionChecklistItem::where('is_active', true)->get();

        foreach ($items as $item) {
            $inspection->items()->create([
                'inspection_checklist_item_id' => $item->id,
                'is_checked' => false,
                'description' => null,
            ]);
        }

        return redirect()->route('truck-mixer-inspections.show', $inspection->id)
                         ->with('success', 'Inspection created successfully.');
    }

    public function show(TruckMixerInspection $truckMixerInspection)
    {
        $truckMixerInspection->load(['items.checklistItem', 'machinery', 'user']);
        return view('admin.truck-mixer-inspections.show', compact('truckMixerInspection'));
    }

    public function edit(TruckMixerInspection $truckMixerInspection)
    {
        $machineries = \App\Models\Machinery::all(['id', 'name']);
        $truckMixerInspection->load('items.checklistItem', 'machinery');
        return view('admin.truck-mixer-inspections.edit', compact('truckMixerInspection', 'machineries'));
    }


    public function update(Request $request, TruckMixerInspection $truckMixerInspection)
    {
        $validated = $request->validate([
            'inspection_date' => 'required|date',
        ]);

        $truckMixerInspection->update($validated);

        // Update responses (if editing results)
        if ($request->has('items')) {
            foreach ($request->items as $itemId => $data) {
                $truckMixerInspection->items()->where('id', $itemId)->update([
                    'is_checked' => $data['is_checked'] ?? false,
                    'description' => $data['description'] ?? null,
                ]);
            }
        }

        return redirect()->route('truck-mixer-inspections.show', $truckMixerInspection)
                         ->with('success', 'Inspection updated successfully.');
    }

    public function destroy(TruckMixerInspection $truckMixerInspection)
    {
        $truckMixerInspection->delete();
        return redirect()->route('truck-mixer-inspections.index')
                         ->with('success', 'Inspection deleted successfully.');
    }
}
