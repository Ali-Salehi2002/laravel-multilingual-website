<?php

namespace App\Http\Controllers\Admin\Machin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Machinery;
use App\Models\VehicleInsurance;
use Morilog\Jalali\Jalalian;

class VehicleInsuranceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $machineryId = $request->get('machinery_id');
        $search = $request->get('search');
    
        $insurances = VehicleInsurance::with('machinery')
            ->whereHas('machinery', function ($q) {
                $q->where('active', 1); // only active machineries
            })
            ->when($machineryId, function ($q, $machineryId) {
                $q->where('machinery_id', $machineryId);
            })
            ->when($search, function ($q, $search) {
                $q->where(function ($query) use ($search) {
                    $query->whereHas('machinery', function ($mq) use ($search) {
                        $mq->where('name', 'like', "%{$search}%");
                    })
                    ->orWhere('insurer', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15);
    
        return view('admin.helpers.machineries.vehicle_insurance.index', compact('insurances', 'machineryId', 'search'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $machineries = Machinery::all();
        return view('admin.helpers.machineries.vehicle_insurance.form', [
            'insurance' => new VehicleInsurance(),
            'machineries' => $machineries,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'machinery_id' => 'required|exists:machineries,id',
            'insurance_number' => 'nullable|string|max:255',
            'insurer' => 'nullable|string|max:255',
            'start_date' => 'nullable|string',
            'end_date' => 'nullable|string',
        ]);

        // Convert Jalali to Gregorian
        if (!empty($data['start_date'])) {
            $data['start_date'] = Jalalian::fromFormat('Y/m/d', $data['start_date'])->toCarbon()->format('Y-m-d');
        }

        if (!empty($data['end_date'])) {
            $data['end_date'] = Jalalian::fromFormat('Y/m/d', $data['end_date'])->toCarbon()->format('Y-m-d');
        }

        VehicleInsurance::create($data);

        return redirect()->route('vehicle-insurances.index')
                        ->with('success', 'بیمه نامه با موفقیت ثبت شد.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VehicleInsurance $vehicleInsurance)
    {
        $machineries = Machinery::all();
        return view('admin.helpers.machineries.vehicle_insurance.form', [
            'insurance' => $vehicleInsurance,
            'machineries' => $machineries,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VehicleInsurance $vehicleInsurance)
    {
        $data = $request->validate([
            'machinery_id' => 'required|exists:machineries,id',
            'insurance_number' => 'nullable|string|max:255',
            'insurer' => 'nullable|string|max:255',
            'start_date' => 'nullable|string',
            'end_date' => 'nullable|string',
        ]);

        // Convert Jalali to Gregorian
        if (!empty($data['start_date'])) {
            $data['start_date'] = Jalalian::fromFormat('Y/m/d', $data['start_date'])->toCarbon()->format('Y-m-d');
        }

        if (!empty($data['end_date'])) {
            $data['end_date'] = Jalalian::fromFormat('Y/m/d', $data['end_date'])->toCarbon()->format('Y-m-d');
        }

        $vehicleInsurance->update($data);

        return redirect()->route('vehicle-insurances.index')
                        ->with('success', 'بیمه نامه با موفقیت بروزرسانی شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VehicleInsurance $vehicleInsurance)
    {
        $vehicleInsurance->delete();

        return redirect()->route('vehicle-insurances.index')
                         ->with('success', 'بیمه نامه با موفقیت حذف شد.');
    }
}
