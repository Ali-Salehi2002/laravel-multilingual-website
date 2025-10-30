<?php

namespace App\Http\Controllers\Admin\Machin;

use App\Models\MachineService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Machinery;
use Morilog\Jalali\Jalalian;

class MachineServiceController extends Controller
{
     public function index()
    {
        $services = MachineService::with('machinery')->latest()->paginate(10);
        return view('admin.machineries.machine_services.index', compact('services'));
    }

    public function create()
    {
        $machineries = Machinery::all();
        return view('admin.machineries.machine_services.create', compact('machineries'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'machinery_id' => 'required|exists:machineries,id',
            'previous_date' => 'nullable|string',
            'next_date' => 'required|string',
            'previous_km' => 'nullable|integer',
            'next_km' => 'required|integer',
            'oil_filter_change' => 'boolean',
            'oil_change' => 'boolean',
            'fuel_filter_check' => 'boolean',
            'fuel_filter_change' => 'boolean',
            'gearbox_oil_check' => 'boolean',
            'gearbox_oil_change' => 'boolean',
            'differential_oil_check' => 'boolean',
            'differential_oil_change' => 'boolean',
            'belt_check' => 'boolean',
            'belt_change' => 'boolean',
            'brake_oil_check' => 'boolean',
            'steering_oil_check' => 'boolean',
            'steering_oil_change' => 'boolean',
            'water' => 'boolean',
            'antifreeze' => 'boolean',
            'air_filter_housing_change' => 'boolean',
            'engine_air_filter_change' => 'boolean',
            'air_filter_check' => 'boolean',
            'greasing' => 'boolean',
            'tire_pressure' => 'boolean',
        ]);

        // Convert Jalali to Gregorian before saving with error handling
        try {
            if (!empty($data['previous_date'])) {
                $data['previous_date'] = Jalalian::fromFormat('Y/m/d', $data['previous_date'])->toCarbon();
            }
            if (!empty($data['next_date'])) {
                $data['next_date'] = Jalalian::fromFormat('Y/m/d', $data['next_date'])->toCarbon();
            }
        } catch (\Exception $e) {
            return back()->withErrors(['next_date' => 'فرمت تاریخ نامعتبر است. از فرمت YYYY/MM/DD استفاده کنید.'])->withInput();
        }

        MachineService::create($data);

        alert()->success('موفق', 'فرم شما با موفقیت ثبت شد');

        return redirect()->route('machine-services.index');
    }

    public function show(MachineService $machineService)
    {
        $checkboxes = [
            'oil_filter_change' => 'تعویض فیلتر روغن',
            'oil_change' => 'تعویض روغن',
            'fuel_filter_inspect' => 'بازدید صافی سوخت',
            'fuel_filter_change' => 'تعویض صافی سوخت',
            'gearbox_oil_check' => 'بازدید سطح روغن گیربکس',
            'gearbox_oil_change' => 'تعویض روغن گیربکس',
            'diff_oil_check' => 'بازدید سطح روغن دیفرانسیل',
            'diff_oil_change' => 'تعویض روغن دیفرانسیل',
            'belt_check' => 'بازدید تسمه',
            'belt_change' => 'تعویض تسمه',
            'brake_oil_check' => 'بازدید سطح روغن ترمز',
            'steering_oil_check' => 'بازدید سطح روغن فرمان',
            'steering_oil_change' => 'تعویض روغن فرمان',
            'water_level' => 'بررسی سطح آب',
            'antifreeze' => 'ضد یخ',
            'air_filter_change' => 'تعویض اتاق هواکش',
            'engine_filter_change' => 'تعویض موتور هواکش',
            'air_filter_inspect' => 'بازدید هواکش',
            'grease' => 'گریس کاری',
            'tire_pressure' => 'تنظیم باد تایرها',
        ];

        return view('admin.machineries.machine_services.show', compact('machineService', 'checkboxes'));
    }


    public function edit(MachineService $machineService)
    {
        $machineries = Machinery::all();

        $checkboxes = [
            'oil_filter_change', 
            'oil_change', 
            'fuel_filter_check',
            'fuel_filter_change',
            'gearbox_oil_check',
            'gearbox_oil_change',
            'differential_oil_check',
            'differential_oil_change',
            'belt_check',
            'belt_change',
            'brake_oil_check',
            'steering_oil_check',
            'steering_oil_change',
            'water',
            'antifreeze',
            'air_filter_box_change',
            'engine_air_filter_change',
            'air_filter_check',
            'greasing',
            'tire_pressure',
        ];

        return view('admin.machineries.machine_services.edit', compact('machineService', 'machineries', 'checkboxes'));
    }

    public function update(Request $request, MachineService $machineService)
    {
        $data = $request->validate([
            'machinery_id' => 'required|exists:machineries,id',
            'previous_date' => 'nullable|string',
            'next_date' => 'required|string',
            'previous_km' => 'nullable|integer',
            'next_km' => 'required|integer',
            'oil_filter_change' => 'boolean',
            'oil_change' => 'boolean',
            'fuel_filter_check' => 'boolean',
            'fuel_filter_change' => 'boolean',
            'gearbox_oil_check' => 'boolean',
            'gearbox_oil_change' => 'boolean',
            'differential_oil_check' => 'boolean',
            'differential_oil_change' => 'boolean',
            'belt_check' => 'boolean',
            'belt_change' => 'boolean',
            'brake_oil_check' => 'boolean',
            'steering_oil_check' => 'boolean',
            'steering_oil_change' => 'boolean',
            'water' => 'boolean',
            'antifreeze' => 'boolean',
            'air_filter_housing_change' => 'boolean',
            'engine_air_filter_change' => 'boolean',
            'air_filter_check' => 'boolean',
            'greasing' => 'boolean',
            'tire_pressure' => 'boolean',
        ]);

        // Convert Jalali to Gregorian with error handling
        try {
            if (!empty($data['previous_date'])) {
                $data['previous_date'] = Jalalian::fromFormat('Y/m/d', $data['previous_date'])->toCarbon();
            }
            if (!empty($data['next_date'])) {
                $data['next_date'] = Jalalian::fromFormat('Y/m/d', $data['next_date'])->toCarbon();
            }
        } catch (\Exception $e) {
            return back()->withErrors(['next_date' => 'فرمت تاریخ نامعتبر است. از فرمت YYYY/MM/DD استفاده کنید.'])->withInput();
        }

        $machineService->update($data);

        return redirect()->route('machine-services.index')->with('success', 'سرویس با موفقیت بروزرسانی شد.');
    }

    public function destroy(MachineService $machineService)
    {
        $machineService->delete();
        return redirect()->route('machine-services.index')->with('success', 'سرویس حذف شد.');
    }

    public function lastService(Machinery $machinery)
    {
        $lastService = $machinery->latestService()->select('next_date', 'next_km')->first();

        if ($lastService && $lastService->next_date) {
            $lastService->next_date_jalali = Jalalian::fromDateTime($lastService->next_date)->format('Y/m/d');
        }

        return response()->json($lastService);
    }

}
