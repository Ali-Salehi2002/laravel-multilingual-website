<?php

namespace App\Http\Controllers\Admin\Daily;

use App\Http\Controllers\Controller;
use App\Models\DailyInputIngredient;
use App\Models\DailyReport;
use Illuminate\Http\Request;

class DailyInputIngredientController extends Controller
{
    public function create(Request $request)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        $selectedReport = $request->daily_report_id;
        return view('admin.daily.daily_input_ingredients.create', compact('dailyReports', 'selectedReport'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'item_name' => 'required|string',
            'unit' => 'required|string',
            'quantity' => 'required|numeric|min:0',
            'nakhl_taqi_qty' => 'required|numeric|min:0',
            'shirino_qty' => 'required|numeric|min:0',
            'tanker_usage' => 'required|numeric|min:0',
            'transport_percent_company' => 'required|numeric|min:0|max:100',
            'transport_percent_customer' => 'required|numeric|min:0|max:100',
        ]);

        $validated['user_id'] = auth()->user()->id;

        DailyInputIngredient::create($validated);

        return redirect()->route('daily-reports.index')->with('success', 'اطلاعات مواد اولیه ثبت شد.');
    }

    public function edit(DailyInputIngredient $dailyInputIngredient)
    {
        $dailyReports = DailyReport::orderBy('report_date', 'desc')->get();
        return view('admin.daily.daily_input_ingredients.create', compact('dailyInputIngredient', 'dailyReports'));
    }

    public function update(Request $request, DailyInputIngredient $ingredient)
    {
        $validated = $request->validate([
            'daily_report_id' => 'required|exists:daily_reports,id',
            'item_name' => 'required|string',
            'unit' => 'required|string',
            'quantity' => 'required|numeric|min:0',
            'nakhl_taqi_qty' => 'required|numeric|min:0',
            'shirino_qty' => 'required|numeric|min:0',
            'tanker_usage' => 'required|numeric|min:0',
            'transport_percent_company' => 'required|numeric|min:0|max:100',
            'transport_percent_customer' => 'required|numeric|min:0|max:100',
        ]);

        $ingredient->update($validated);

        return redirect()->route('daily-reports.index')->with('success', 'اطلاعات مواد اولیه بروزرسانی شد.');
    }

    public function destroy(DailyInputIngredient $ingredient)
    {
        $ingredient->delete();
        return redirect()->route('daily-reports.index')->with('success', 'اطلاعات مواد اولیه حذف شد.');
    }
}
