<?php

namespace App\Http\Controllers\Admin\Helpers;

use App\Http\Controllers\Controller;
use App\Models\InspectionChecklistItem;
use Illuminate\Http\Request;

class InspectionChecklistItemController extends Controller
{
    public function index()
    {
        $items = InspectionChecklistItem::orderBy('item_number')->get();
        return view('admin.helpers-data.inspection_checklist_items.index', compact('items'));
    }

    public function create()
    {
        return view('admin.helpers-data.inspection_checklist_items.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_number' => 'required|integer|unique:inspection_checklist_items',
            'item_title' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        InspectionChecklistItem::create($data);

        alert()->success('موفق', 'مورد چک لیست با موفقیت اضافه شد');

        return redirect()->route('inspection-checklist-items.index');
    }

    public function edit(InspectionChecklistItem $inspectionChecklistItem)
    {
        return view('admin.helpers-data.inspection_checklist_items.edit', compact('inspectionChecklistItem'));
    }

    public function update(Request $request, InspectionChecklistItem $inspectionChecklistItem)
    {
        $data = $request->validate([
            'item_number' => 'required|integer|unique:inspection_checklist_items,item_number,' . $inspectionChecklistItem->id,
            'item_title' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->has('is_active');

        $inspectionChecklistItem->update($data);

        alert()->success('موفق', 'مورد چک لیست با موفقیت ویرایش شد');

        return redirect()->route('inspection-checklist-items.index');
    }

    public function destroy(InspectionChecklistItem $inspectionChecklistItem)
    {
        // Check if item is used in any inspection responses
        if ($inspectionChecklistItem->inspectionItemResponses()->exists()) {
            alert()->error('خطا', 'امکان حذف وجود ندارد. این مورد در بازرسی‌ها استفاده شده است.');
            return redirect()->route('inspection-checklist-items.index');
        }

        $inspectionChecklistItem->delete();

        alert()->success('موفق', 'مورد چک لیست با موفقیت حذف شد');

        return redirect()->route('inspection-checklist-items.index');
    }
}

