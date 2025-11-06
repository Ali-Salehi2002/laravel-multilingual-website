<?php

namespace App\Http\Controllers\Admin\Helpers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Machinery;

class MachineryController extends Controller
{
    public function index(Request $request)
    {
        $query = Machinery::query();
    
        // If a search term exists, filter by name or plate
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('plate', 'like', "%{$search}%");
        }
    
        $machineries = $query->latest()->paginate(10);
    
        return view('admin.helpers.machineries.index', compact('machineries'));
    }    

    public function create()
    {
        $types = Machinery::pluck('type')->unique();
        
        return view('admin.helpers.machineries.create', compact('types'));
    }
        public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'plate' => 'nullable|string|max:255',
            'active' => 'required|boolean',
        ]);

        Machinery::create($request->all());

        return redirect()->route('machineries.index')
                         ->with('success', 'ماشین آلات و تجهیزات با موفقیت اضافه شد.');
    }

    public function edit(Machinery $machinery)
    {
        $types = Machinery::pluck('type')->unique();
        
        return view('admin.helpers.machineries.edit', compact('machinery','types'));
    }

    public function update(Request $request, Machinery $machinery)
    {

        $request->validate([
            'type' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'plate' => 'nullable|string|max:255',
            'active' => 'required|boolean',
        ]);

        $machinery->update($request->all());

        return redirect()->route('machineries.index')
                         ->with('success', 'ماشین آلات و تجهیزات با موفقیت ویرایش شد.');
    }

    public function destroy(Machinery $machinery)
    {
        $machinery->delete();

        return redirect()->route('machineries.index')
                         ->with('success', 'ماشین آلات و تجهیزات با موفقیت حذف شد.');
    }


    public function hub()
    {
        return view('admin.helpers.machineries.hub');
    }
    public function dataEntry()
    {
        return view('admin.helpers.machineries.data_entry');
    }

    public function report()
    {
        // Get machineries with relationships, filtered by system = 'خودرو', only active, ordered by type and name
        $machineries = Machinery::with(['latestInsurance', 'latestInspection', 'additionalInfo'])
            ->where('active', 1) // only active machineries
            ->whereHas('additionalInfo', function ($query) {
                $query->where('system', 'خودرو');
            })
            ->orderBy('type')   // first order by type
            ->orderBy('name')   // then by name
            ->paginate(20);
    
        // Group by type for the Blade view
        $machineriesByType = $machineries->groupBy('type');
    
        return view('admin.helpers.machineries.report', compact('machineries', 'machineriesByType'));
    }    


}
