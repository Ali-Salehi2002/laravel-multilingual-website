<?php

namespace App\Http\Controllers\Admin\Machin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Machinery;
use App\Models\MachineryAdditionalInfo;

class MachineryAdditionalInfoController extends Controller
{
     // Show the form for create/edit
    public function editOrCreate(Machinery $machinery)
    {
        $additionalInfo = $machinery->additionalInfo ?? new MachineryAdditionalInfo();
        return view('admin.machineries.machine_services.additional.form', compact('machinery', 'additionalInfo'));
    }

    // Handle create or update
    public function storeOrUpdate(Request $request, Machinery $machinery)
    {
        $data = $request->validate([
            'system' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'capacity' => 'nullable|string|max:255',
            'fuel_type' => 'nullable|string|max:255',
            'city_plate' => 'nullable|string|max:255',       // شهر پلاک
            'serial_plate' => 'nullable|string|max:255',     // سریال پلاک
            'engine_number' => 'nullable|string|max:255',    // شماره موتور
            'chassis_number' => 'nullable|string|max:255',   // شماره شاسی
            'vin' => 'nullable|string|max:255',              // VIN
            'car_color' => 'nullable|string|max:255',        // رنگ خودرو
        ]);

        $machinery->additionalInfo()->updateOrCreate(
            ['machinery_id' => $machinery->id],
            $data
        );

        return redirect()->route('machineries.index')
                         ->with('success', 'اطلاعات تکمیلی با موفقیت ذخیره شد.');
    }

}
