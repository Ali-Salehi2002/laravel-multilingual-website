<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Tender;

class AdminController extends Controller
{
    public function index()
    {
        $user = auth()->user(); 

        // Count uncommented tenders for badge
        $uncommentedTendersCount = 0;

        if ($user->can('tender-comments.create')) {
            $uncommentedTendersCount = Tender::where('status', 'in_progress')
                ->whereDoesntHave('tenderComments', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->count();
        }

        return view('admin.index', compact('uncommentedTendersCount'));
    }

    // Section Index Pages
    public function machineries()
    {
        return view('admin.machineries.index');
    }

    public function salesOpportunities()
    {
        return view('admin.sales-opportunities.index');
    }

    public function salesOpportunitiesRedirect()
    {
        $user = auth()->user();
        
        // If user can create, redirect to create page
        if ($user->can('Create-sales-opportunities')) {
            return redirect()->route('sales.create');
        }
        
        // If user can see, redirect to index page
        if ($user->can('See-sales-opportunities')) {
            return redirect()->route('sales.index');
        }
        
        // If no permissions, redirect back to sales opportunities with error
        return redirect()->route('sales-opportunities.index')
                         ->with('error', 'شما دسترسی لازم برای مشاهده فرصت‌های فروش را ندارید');
    }

    public function helpersData()
    {
        return view('admin.helpers-data.index');
    }

    public function tendersRedirect()
    {
        $user = auth()->user();
        
        // If user can create, redirect to create page
        if ($user->can('tenders.create')) {
            return redirect()->route('tenders.create');
        }
        
        // If user can view, redirect to index page
        if ($user->can('tenders.view')) {
            return redirect()->route('tenders.index');
        }
        
        // If no permissions, redirect back with error
        return redirect()->route('admin')
                         ->with('error', 'شما دسترسی لازم برای مشاهده مناقصات را ندارید');
    }

    public function dailySales()
    {
        return view('admin.daily-sales.index');
    }

    public function dailySalesReports()
    {
        return view('admin.daily-sales.reports.index');
    }

    public function dailyConcreteSalesRedirect()
    {
        $user = auth()->user();
        
        // If user can create, redirect to create page
        if ($user->can('daily-concrete-sales.create')) {
            return redirect()->route('daily-concrete-sales.create');
        }
        
        // Otherwise redirect to index page
        return redirect()->route('daily-concrete-sales.index');
    }

} 
