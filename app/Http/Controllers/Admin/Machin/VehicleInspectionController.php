<?php

namespace App\Http\Controllers\Admin\Machin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VehicleInspection;
use App\Models\Machinery;
use Morilog\Jalali\Jalalian;

class VehicleInspectionController extends Controller
{
    public function index()
    {
        $inspections = VehicleInspection::with('machinery')
            ->whereHas('machinery', function ($q) {
                $q->where('active', 1); // only active machineries
            })
            ->latest()
            ->paginate(15);

        return view('admin.helpers.machineries.vehicle_inspection.index', compact('inspections'));
    }

    public function create()
    {
        $machineries = Machinery::all();
        return view('admin.helpers.machineries.vehicle_inspection.form', [
            'inspection' => new VehicleInspection(),
            'machineries' => $machineries
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'machinery_id' => 'required|exists:machineries,id',
            'valid_until' => 'nullable|string',
        ]);

        if (!empty($data['valid_until'])) {
            $data['valid_until'] = Jalalian::fromFormat('Y/m/d', $data['valid_until'])->toCarbon()->format('Y-m-d');
        }

        VehicleInspection::create($data);

        return redirect()->route('vehicle-inspections.index')
                         ->with('success', 'معاینه فنی با موفقیت ثبت شد.');
    }

    public function edit(VehicleInspection $vehicleInspection)
    {
        $machineries = Machinery::all();
        return view('admin.helpers.machineries.vehicle_inspection.form', [
            'inspection' => $vehicleInspection,
            'machineries' => $machineries
        ]);
    }

    public function update(Request $request, VehicleInspection $vehicleInspection)
    {
        $data = $request->validate([
            'machinery_id' => 'required|exists:machineries,id',
            'valid_until' => 'nullable|string',
        ]);

        if (!empty($data['valid_until'])) {
            $data['valid_until'] = Jalalian::fromFormat('Y/m/d', $data['valid_until'])->toCarbon()->format('Y-m-d');
        }

        $vehicleInspection->update($data);

        return redirect()->route('vehicle-inspections.index')
                         ->with('success', 'معاینه فنی با موفقیت بروزرسانی شد.');
    }

    public function destroy(VehicleInspection $vehicleInspection)
    {
        $vehicleInspection->delete();
        return redirect()->route('vehicle-inspections.index')
                         ->with('success', 'معاینه فنی با موفقیت حذف شد.');
    }
}
