<?php

namespace App\Http\Controllers\Admin\Helpers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Machinery;

class MachineryController extends Controller
{
     public function index()
    {
        $machineries = Machinery::latest()->paginate(10);
        return view('admin.helpers-data.machineries.index', compact('machineries'));
    }

    public function create()
    {
        $types = Machinery::distinct()->pluck('type');
        
        return view('admin.helpers-data.machineries.create', compact('types'));
    }
        public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'plate' => 'nullable|string|max:255',
        ]);

        Machinery::create($validated);

        return redirect()->route('machineries.index')
                         ->with('success', 'ماشین آلات و تجهیزات با موفقیت اضافه شد.');
    }

    public function edit(Machinery $machinery)
    {
        $types = Machinery::distinct()->pluck('type');
        
        return view('admin.helpers-data.machineries.edit', compact('machinery','types'));
    }

    public function update(Request $request, Machinery $machinery)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'plate' => 'nullable|string|max:255',
        ]);

        $machinery->update($validated);

        return redirect()->route('machineries.index')
                         ->with('success', 'ماشین آلات و تجهیزات با موفقیت ویرایش شد.');
    }

    public function destroy(Machinery $machinery)
    {
        // Check for related records
        if ($machinery->documents()->exists() || 
            $machinery->insurances()->exists() || 
            $machinery->inspections()->exists() ||
            $machinery->services()->exists()) {
            alert()->error('خطا', 'امکان حذف وجود ندارد. ماشین دارای سوابق مرتبط است.');
            return redirect()->route('machineries.index');
        }

        $machinery->delete();

        alert()->success('موفق', 'ماشین آلات و تجهیزات با موفقیت حذف شد.');
        return redirect()->route('machineries.index');
    }

    public function dataEntry()
    {
        return view('admin.machineries.data_entry');
    }

    public function report()
    {
        // Get machineries with relationships, filtered by system = 'خودرو', ordered by type and name
        $machineries = Machinery::with(['latestInsurance', 'latestInspection', 'additionalInfo'])
            ->whereHas('additionalInfo', function ($query) {
                $query->where('system', 'خودرو');
            })
            ->orderBy('type')   // first order by type
            ->orderBy('name')   // then by name
            ->paginate(20);

        // Group by type for the Blade view
        $machineriesByType = $machineries->groupBy('type');

        return view('admin.helpers-data.machineries.report', compact('machineries', 'machineriesByType'));
    }


}
