<?php

namespace App\Http\Controllers\Admin\Daily;

use App\Http\Controllers\Controller;
use App\Models\DailyMachinery;
use App\Models\DailyReport;
use Illuminate\Http\Request;

class DailyMachineryController extends Controller
{
    public function create(Request $request)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        $selectedReport = $request->daily_report_id;

        return view('admin.daily.daily_machineries.create', compact('dailyReports', 'selectedReport'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'machine_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'count' => 'required|integer|min:0',
            'active' => 'required|integer|min:0|lte:count',
            'inactive' => 'required|integer|min:0|lte:count',
            'location' => 'required|string|max:255',
            'owner' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Validate that active + inactive <= count
        if ($validated['active'] + $validated['inactive'] > $validated['count']) {
            return back()->withErrors(['active' => 'مجموع فعال و غیرفعال نمی‌تواند بیشتر از تعداد کل باشد.'])->withInput();
        }

        $validated['user_id'] = auth()->id();

        DailyMachinery::create($validated);

        return redirect()->route('daily-reports.index')->with('success', 'ماشین‌آلات ثبت شد.');
    }

    public function edit(DailyMachinery $dailyMachinery)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();

        return view('admin.daily.daily_machineries.create', compact('dailyMachinery', 'dailyReports'));
    }

    public function update(Request $request, DailyMachinery $dailyMachinery)
    {
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'machine_name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'count' => 'required|integer|min:0',
            'active' => 'required|integer|min:0|lte:count',
            'inactive' => 'required|integer|min:0|lte:count',
            'location' => 'required|string|max:255',
            'owner' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Validate that active + inactive <= count
        if ($validated['active'] + $validated['inactive'] > $validated['count']) {
            return back()->withErrors(['active' => 'مجموع فعال و غیرفعال نمی‌تواند بیشتر از تعداد کل باشد.'])->withInput();
        }

        $dailyMachinery->update($validated);

        return redirect()->route('daily-reports.index')->with('success', 'ماشین‌آلات بروزرسانی شد.');
    }

    public function destroy(DailyMachinery $dailyMachinery)
    {
        $dailyMachinery->delete();

        return redirect()->route('daily-reports.index')->with('success', 'ماشین‌آلات حذف شد.');
    }
}
