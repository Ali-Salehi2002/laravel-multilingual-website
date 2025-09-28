<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyConcreteSale;
use App\Models\DailyReport;
use Illuminate\Http\Request;

class DailyConcreteSaleController extends Controller
{
    public function create(Request $request)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        $selectedReport = $request->daily_report_id;
        return view('admin.daily_concrete_sales.create', compact('dailyReports', 'selectedReport'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'customer_name' => 'required|string',
            'prev_day_plan' => 'required|numeric|min:0',
            'prev_day_sales' => 'required|numeric|min:0',
            'deduction' => 'required|numeric|min:0',
            'today_plan' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        DailyConcreteSale::create($validated);

        return redirect()->route('daily-reports.index')->with('success', 'فروش بتن ثبت شد.');
    }

    public function edit(DailyConcreteSale $dailyConcreteSale)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        return view('admin.daily_concrete_sales.create', compact('dailyConcreteSale', 'dailyReports'));
    }

    public function update(Request $request, DailyConcreteSale $dailyConcreteSale)
    {
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'customer_name' => 'required|string',
            'prev_day_plan' => 'required|numeric|min:0',
            'prev_day_sales' => 'required|numeric|min:0',
            'deduction' => 'required|numeric|min:0',
            'today_plan' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $dailyConcreteSale->update($validated);

        return redirect()->route('daily-reports.index')->with('success', 'فروش بتن بروزرسانی شد.');
    }

    public function destroy(DailyConcreteSale $dailyConcreteSale)
    {
        $dailyConcreteSale->delete();
        return redirect()->route('daily-reports.index')->with('success', 'فروش بتن حذف شد.');
    }
}
