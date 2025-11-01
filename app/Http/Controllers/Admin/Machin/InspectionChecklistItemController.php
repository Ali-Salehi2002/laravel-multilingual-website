<?php

namespace App\Http\Controllers\Admin\Machin;

use App\Http\Controllers\Controller;
use App\Models\InspectionChecklistItem;
use Illuminate\Http\Request;

class InspectionChecklistItemController extends Controller
{
    public function index()
    {
        $items = InspectionChecklistItem::orderBy('item_number')->paginate(20);
        return view('admin.truck-mixer-inspections.checklist-items.index', compact('items'));
    }

    public function create()
    {
        return view('admin.truck-mixer-inspections.checklist-items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_number' => 'required|integer',
            'item_title' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        InspectionChecklistItem::create($validated);
        return redirect()->route('inspection-checklist-items.index')
                         ->with('success', 'Checklist item added successfully.');
    }

    public function edit(InspectionChecklistItem $inspectionChecklistItem)
    {
        return view('admin.truck-mixer-inspections.checklist-items.edit', compact('inspectionChecklistItem'));
    }

    public function update(Request $request, InspectionChecklistItem $inspectionChecklistItem)
    {
        $validated = $request->validate([
            'item_number' => 'required|integer',
            'item_title' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $inspectionChecklistItem->update($validated);
        return redirect()->route('inspection-checklist-items.index')
                         ->with('success', 'Checklist item updated successfully.');
    }

    public function destroy(InspectionChecklistItem $inspectionChecklistItem)
    {
        $inspectionChecklistItem->delete();
        return redirect()->route('inspection-checklist-items.index')
                         ->with('success', 'Checklist item deleted successfully.');
    }
}
