<?php

namespace App\Http\Controllers\Admin\Daily;

use App\Http\Controllers\Controller;
use App\Models\DailyInventory;
use App\Models\DailyReport;
use Illuminate\Http\Request;

class DailyInventoryController extends Controller
{
     public function create(Request $request)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        $selectedReport = $request->daily_report_id;
        return view('admin.daily.daily_inventories.create', compact('dailyReports', 'selectedReport'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'item_name' => 'required|string',
            'unit' => 'required|string',
            'nakhl_taqi_qty' => 'required|numeric|min:0',
            'shirino_1_qty' => 'required|numeric|min:0',
            'shirino_1_5_qty' => 'required|numeric|min:0',
        ]);

        $validated['user_id'] = auth()->user()->id;

        DailyInventory::create($validated);

        return redirect()->route('daily-reports.index')->with('success', 'اطلاعات موجودی ثبت شد.');
    }

    public function edit(DailyInventory $dailyInventory)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        return view('admin.daily.daily_inventories.create', compact('dailyInventory', 'dailyReports'));
    }

    public function update(Request $request, DailyInventory $dailyInventory)
    {
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'item_name' => 'required|string',
            'unit' => 'required|string',
            'nakhl_taqi_qty' => 'required|numeric|min:0',
            'shirino_1_qty' => 'required|numeric|min:0',
            'shirino_1_5_qty' => 'required|numeric|min:0',
        ]);

        $dailyInventory->update($validated);

        return redirect()->route('daily-reports.index')->with('success', 'اطلاعات موجودی بروزرسانی شد.');
    }

    public function destroy(DailyInventory $dailyInventory)
    {
        $dailyInventory->delete();
        return redirect()->route('daily-reports.index')->with('success', 'اطلاعات موجودی حذف شد.');
    }
}
