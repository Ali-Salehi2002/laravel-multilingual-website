<?php

namespace App\Http\Controllers\Admin\Daily;

use App\Http\Controllers\Controller;
use App\Models\DailyFood;
use App\Models\DailyReport;
use Illuminate\Http\Request;

class DailyFoodController extends Controller
{
      public function create(Request $request)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        $selectedReport = $request->daily_report_id;
        return view('admin.daily.daily_foods.create', compact('dailyReports', 'selectedReport'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'meal_type' => 'required|in:صبحانه,ناهار,شام',
            'menu_description' => 'required|string',
            'portions_count' => 'required|integer|min:0',
        ]);

        $validated['user_id'] = auth()->user()->id;

        DailyFood::create($validated);

        return redirect()->route('daily-reports.index')->with('success', 'اطلاعات غذا ثبت شد.');
    }

    public function edit(DailyFood $dailyFood)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        return view('admin.daily.daily_foods.create', compact('dailyFood', 'dailyReports'));
    }

    public function update(Request $request, DailyFood $dailyFood)
    {
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'meal_type' => 'required|in:صبحانه,ناهار,شام',
            'menu_description' => 'required|string',
            'portions_count' => 'required|integer|min:0',
        ]);

        $dailyFood->update($validated);

        return redirect()->route('daily-reports.index')->with('success', 'اطلاعات غذا بروزرسانی شد.');
    }

    public function destroy(DailyFood $dailyFood)
    {
        $dailyFood->delete();
        return redirect()->route('daily-reports.index')->with('success', 'اطلاعات غذا حذف شد.');
    }
}
