<?php

namespace App\Http\Controllers\Admin\Daily;

use App\Http\Controllers\Controller;
use App\Models\DailyPersonnel;
use App\Models\DailyReport;
use Illuminate\Http\Request;

class DailyPersonnelController extends Controller
{
       public function index()
    {
        $personnels = DailyPersonnel::with('dailyReport')->latest()->paginate(15);
        return view('admin.daily.daily_personnels.index', compact('personnels'));
    }

    public function create()
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        return view('admin.daily.daily_personnels.create', compact('dailyReports'));
    }

    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'position' => 'required|string',
            'count_present' => 'required|integer|min:0',
            'count_absent' => 'required|integer|min:0',
            'count_mission_leave' => 'required|integer|min:0',
        ]);

        $validated['user_id'] = auth()->user()->id;
        
        DailyPersonnel::create($validated);

        return redirect()->route('daily-reports.index')->with('success', 'اطلاعات پرسنل ثبت شد.');
    }

    public function edit(DailyPersonnel $dailyPersonnel)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        return view('admin.daily.daily_personnels.create', compact('dailyPersonnel', 'dailyReports'));
    }

    public function update(Request $request, DailyPersonnel $dailyPersonnel)
    {
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'position' => 'required|string',
            'count_present' => 'required|integer|min:0',
            'count_absent' => 'required|integer|min:0',
            'count_mission_leave' => 'required|integer|min:0',
        ]);

        $dailyPersonnel->update($validated);

        return redirect()->route('daily-reports.index')->with('success', 'اطلاعات پرسنل بروزرسانی شد.');
    }

    public function destroy(DailyPersonnel $dailyPersonnel)
    {
        $dailyPersonnel->delete();
        return redirect()->route('daily-reports.index')->with('success', 'اطلاعات پرسنل حذف شد.');
    }
}
