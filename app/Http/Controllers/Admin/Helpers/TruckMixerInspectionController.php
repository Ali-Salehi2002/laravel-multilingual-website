<?php

namespace App\Http\Controllers\Admin\Helpers;

use App\Http\Controllers\Controller;
use App\Models\TruckMixerInspection;
use App\Models\InspectionItem;
use App\Models\InspectionItemResponse;
use App\Models\InspectionChecklistItem;
use App\Models\Machinery;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class TruckMixerInspectionController extends Controller
{
    // Get active checklist items from database
    private function getChecklistItems()
    {
        return InspectionChecklistItem::where('is_active', true)
            ->orderBy('item_number')
            ->get();
    }

    public function index(Request $request)
    {
        $query = TruckMixerInspection::with('user', 'inspectionItems', 'machinery');

        // Search functionality
        $search = $request->get('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                    ->orWhere('inspection_location', 'like', "%{$search}%")
                    ->orWhereHas('machinery', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('plate', 'like', "%{$search}%");
                    });
            });
        }

        $inspections = $query->orderBy('inspection_date', 'desc')
            ->paginate(15);

        return view('admin.machineries.truck_mixer_inspections.index', compact('inspections', 'search'));
    }

    public function create()
    {
        $checklistItems = $this->getChecklistItems();
        $machineries = Machinery::orderBy('name')->get();
        return view('admin.machineries.truck_mixer_inspections.create', compact('checklistItems', 'machineries'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'machinery_id' => 'required|exists:machineries,id',
            'company_name' => 'required|string|max:255',
            'inspection_location' => 'required|string|max:255',
            'inspection_date' => 'required|string',
        ]);

        // Convert Jalali date to Gregorian with error handling
        try {
            if (!empty($data['inspection_date'])) {
                $data['inspection_date'] = Jalalian::fromFormat('Y/m/d', $data['inspection_date'])->toCarbon();
            }
        } catch (\Exception $e) {
            return back()->withErrors(['inspection_date' => 'فرمت تاریخ نامعتبر است. از فرمت YYYY/MM/DD استفاده کنید.'])->withInput();
        }

        $data['user_id'] = auth()->id();

        // Create inspection
        $inspection = TruckMixerInspection::create($data);

        // Create inspection item responses
        $checklistItems = $this->getChecklistItems();
        foreach ($checklistItems as $item) {
            InspectionItemResponse::create([
                'truck_mixer_inspection_id' => $inspection->id,
                'inspection_checklist_item_id' => $item->id,
                'is_checked' => $request->input("item_{$item->id}_checked", false),
                'description' => $request->input("item_{$item->id}_description"),
            ]);
        }

        alert()->success('موفق', 'چک لیست بازرسی با موفقیت ثبت شد');

        return redirect()->route('truck-mixer-inspections.show', $inspection->id);
    }

    public function show(TruckMixerInspection $truckMixerInspection)
    {
        $truckMixerInspection->load(['inspectionItems', 'user', 'machinery']);
        
        return view('admin.machineries.truck_mixer_inspections.show', compact('truckMixerInspection'));
    }

    public function edit(TruckMixerInspection $truckMixerInspection)
    {
        $truckMixerInspection->load('inspectionItemResponses');
        $checklistItems = $this->getChecklistItems();
        $machineries = Machinery::orderBy('name')->get();
        
        return view('admin.machineries.truck_mixer_inspections.edit', compact('truckMixerInspection', 'checklistItems', 'machineries'));
    }

    public function update(Request $request, TruckMixerInspection $truckMixerInspection)
    {
        $data = $request->validate([
            'machinery_id' => 'required|exists:machineries,id',
            'company_name' => 'required|string|max:255',
            'inspection_location' => 'required|string|max:255',
            'inspection_date' => 'required|string',
        ]);

        // Convert Jalali date to Gregorian with error handling
        try {
            if (!empty($data['inspection_date'])) {
                $data['inspection_date'] = Jalalian::fromFormat('Y/m/d', $data['inspection_date'])->toCarbon();
            }
        } catch (\Exception $e) {
            return back()->withErrors(['inspection_date' => 'فرمت تاریخ نامعتبر است. از فرمت YYYY/MM/DD استفاده کنید.'])->withInput();
        }

        $truckMixerInspection->update($data);

        // Update inspection item responses
        foreach ($truckMixerInspection->inspectionItemResponses as $response) {
            $response->update([
                'is_checked' => $request->input("item_{$response->inspection_checklist_item_id}_checked", false),
                'description' => $request->input("item_{$response->inspection_checklist_item_id}_description"),
            ]);
        }

        alert()->success('موفق', 'چک لیست بازرسی با موفقیت ویرایش شد');

        return redirect()->route('truck-mixer-inspections.show', $truckMixerInspection->id);
    }

    public function destroy(TruckMixerInspection $truckMixerInspection)
    {
        $truckMixerInspection->delete();
        
        alert()->success('موفق', 'چک لیست بازرسی با موفقیت حذف شد');

        return redirect()->route('truck-mixer-inspections.index');
    }
}

