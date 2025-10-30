<?php

namespace App\Http\Controllers\Admin\Tender;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Tender;
use Morilog\Jalali\Jalalian;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;

class TenderController extends Controller
{

    public function __construct()
    {
        // Apply permissions middleware
        $this->middleware('can:tenders.view')->only(['index', 'show']);
        $this->middleware('can:tenders.create')->only(['create', 'store']);
        $this->middleware('can:tenders.edit')->only(['edit', 'update']);
        $this->middleware('can:tenders.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $user = $request->user(); // currently logged-in user

        // Get all permissions the user has (including via roles)
        $permissions = $user->permissions()->pluck('name');

        // Log to Laravel log (storage/logs/laravel.log)
        \Log::info('Current user permissions', [
            'user_id' => $user->id,
            'permissions' => $permissions,
        ]);

        // Also send to browser console via JS
        echo "<script>console.log('User permissions:', " . json_encode($permissions) . ");</script>";


        $userId = auth()->user()->id;
        $query = Tender::query();

        // Search filter
        $search = $request->get('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('employer', 'like', "%{$search}%");
            });
        }

        // Define DB statuses
        $dbStatuses = [
            'approved' => 'تایید جهت برآورد',
            'rejected' => 'تایید نشده',
            'participated' => 'برآورد شده',
            'won' => 'مناقصات برنده شده',
            'lost' => 'مناقصات باخته',
            'didnt_participate' => 'شرکت نکرده',
        ];

        // Status labels for breadcrumbs
        $statusLabels = [
            'supervision' => 'صندوق ورودی',
            'approved' => 'تایید جهت برآورد',
            'rejected' => 'تایید نشده',
            'participated' => 'برآورد شده',
            'won' => 'برنده شده',
            'lost' => 'برنده نشده',
            'didnt_participate' => 'شرکت نکرده / برآورد نشده',
        ];

        // Default status
        $status = $request->status ?? 'supervision';

        // Filter by status
        if ($status === 'supervision') {
            // Include all in_progress tenders
            $query->where('status', 'in_progress');
        } elseif (array_key_exists($status, $dbStatuses)) {
            $query->where('status', $status);
        }

        // Sorting
        if ($status === 'approved') {
            $query->orderBy('proposal_deadline', 'asc');
            $tenders = $query->get();
        } else {
            $sort = $request->get('sort', 'created_at');
            $direction = $request->get('direction', 'desc');
            if (in_array($sort, ['title','employer','amount','document_receive_date','proposal_deadline','created_at'])) {
                $query->orderBy($sort, $direction);
            }
        }
        
        // Eager load comments and tender control
        $tenders = $query->with(['tenderComments', 'tenderControle'])->get();

        // For supervision status: Split into un-commented and commented
        $uncommentedTenders = collect();
        $commentedTenders = collect();
        
        if ($status === 'supervision') {
            $uncommentedTenders = $tenders->filter(function($tender) use ($userId) {
                return $tender->tenderComments->where('user_id', $userId)->isEmpty();
            });
            
            $commentedTenders = $tenders->filter(function($tender) use ($userId) {
                return $tender->tenderComments->where('user_id', $userId)->isNotEmpty();
            });
            
            // Merge them with uncommented first
            $tenders = $uncommentedTenders->merge($commentedTenders);
        }

        // Manual pagination to keep it working with Collection
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $tenders->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $tenders = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $tenders->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        // Sidebar data
        $hasInProgress = Tender::where('status', 'in_progress')->exists();
        $statusCounts = [
            'supervision' => Tender::where('status', 'in_progress')->count(),
        ];
        foreach ($dbStatuses as $key => $label) {
            $statusCounts[$key] = Tender::where('status', $key)->count();
        }

        return view('admin.tenders.index', compact(
            'tenders', 'dbStatuses', 'statusCounts', 'hasInProgress', 'status', 'search',
            'uncommentedTenders', 'commentedTenders', 'statusLabels'
        ));
    }


    public function create()
    {
        $paymentMethods = \App\Models\Tender::whereNotNull('payment_method')
        ->distinct()
        ->pluck('payment_method');
    
        return view('admin.tenders.create', compact('paymentMethods'));
    }

    public function store(Request $request)
    { 
        // Remove commas so numeric validation passes
        $request->merge([
            'amount' => $request->amount ? str_replace(',', '', $request->amount) : null,
        ]);

        // Validate input
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'employer' => 'required|string|max:255',
            'amount' => 'nullable|numeric',
            'is_two_stage' => 'boolean',
            'document_receive_date' => 'nullable|date',
            'proposal_deadline' => 'nullable|date',
            'pdf_path' => 'nullable|file|mimes:pdf|max:10240', // max 10MB
            'payment_method' => 'nullable|string|max:255',
            'taadil' => 'nullable|boolean',               // تعدیل
            'pish_pardakht' => 'nullable|boolean',       // پیش‌پرداخت
            'visit_date' => 'nullable|date',
            'mandatory_visit' => 'nullable|boolean',
            'pish_pardakht_percent' => 'nullable|string|max:400',
            'description' => 'nullable|string',
            'contract_duration' => 'nullable|string',
        ]); 

        // Convert Jalali dates to Gregorian
        if (!empty($data['document_receive_date'])) {
            $data['document_receive_date'] = Jalalian::fromFormat('Y/m/d', $data['document_receive_date'])->toCarbon();
        }
        if (!empty($data['proposal_deadline'])) {
            $data['proposal_deadline'] = Jalalian::fromFormat('Y/m/d', $data['proposal_deadline'])->toCarbon();
        }
        if (!empty($data['visit_date'])) {
            $data['visit_date'] = Jalalian::fromFormat('Y/m/d', $data['visit_date'])->toCarbon();
        }


        // Handle PDF upload
        if ($request->hasFile('pdf_path')) {
            $path = $request->file('pdf_path')->store('tenders', 'public');
            $data['pdf_path'] = $path;
        }

        // Set the current user as creator
        $data['user_id'] = auth()->user()->id;

        // Create tender
        $tender = Tender::create($data);

        alert()->success('موفق', 'مناقصه با موفقیت ایجاد شد');

        return redirect()->route('tenders.index', $tender->id);
    }

    public function show(Tender $tender)
    {
        $previousStatuses = Tender::distinct()
            ->pluck('status')
            ->filter()
            ->values();

        // Load all comments with user relationship
        $tender->load(['tenderComments.user']);

        // Group comments by user, newest first
        $groupedComments = $tender->tenderComments
            ->sortByDesc('created_at')
            ->groupBy('user_id')
            ->map(function ($comments) {
                $latest = $comments->first();
                $older = $comments->slice(1); // all except latest
                return [
                    'latest' => $latest,
                    'older' => $older,
                ];
            });

        // Get current user's latest comment if exists
        $userComment = $tender->tenderComments
            ->where('user_id', auth()->id())
            ->sortByDesc('created_at')
            ->first();

        // Status label for breadcrumb
        $statusLabels = [
            'in_progress' => 'صندوق ورودی',
            'approved' => 'تایید جهت برآورد',
            'rejected' => 'تایید نشده',
            'participated' => 'برآورد شده',
            'won' => 'برنده شده',
            'lost' => 'برنده نشده',
            'didnt_participate' => 'شرکت نکرده / برآورد نشده',
        ];
        $statusLabel = $statusLabels[$tender->status] ?? 'نامشخص';

        return view('admin.tenders.show', compact(
            'tender',
            'userComment',
            'previousStatuses',
            'groupedComments',
            'statusLabel'
        ));
    }


    public function edit(Tender $tender)
    {
        $paymentMethods = \App\Models\Tender::whereNotNull('payment_method')
        ->distinct()
        ->pluck('payment_method');

        return view('admin.tenders.edit', compact('tender','paymentMethods'));
    }

    public function update(Request $request, Tender $tender)
    {
        // Remove commas so numeric validation passes
        $request->merge([
            'amount' => $request->amount ? str_replace(',', '', $request->amount) : null,
        ]);
        
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'employer' => 'required|string|max:255',
            'amount' => 'nullable|numeric',
            'is_two_stage' => 'boolean',
            'document_receive_date' => 'nullable|string',
            'proposal_deadline' => 'nullable|string',
            'pdf_path' => 'nullable|file|mimes:pdf|max:10240',
            'payment_method' => 'nullable|string|max:255',
            'taadil' => 'nullable|boolean',               // تعدیل
            'pish_pardakht' => 'nullable|boolean',       // پیش‌پرداخت
            'visit_date' => 'nullable|date',
            'mandatory_visit' => 'nullable|boolean',
            'pish_pardakht_percent' => 'nullable|string|max:400',
            'description' => 'nullable|string',
            'contract_duration' => 'nullable|string',
        ]);

        if ($request->hasFile('pdf_path')) {
            // Delete old PDF if exists
            if ($tender->pdf_path && Storage::disk('public')->exists($tender->pdf_path)) {
                Storage::disk('public')->delete($tender->pdf_path);
            }

            // Store new PDF
            $path = $request->file('pdf_path')->store('tenders', 'public');
            $data['pdf_path'] = $path;
        }


        // Convert Jalali dates to Gregorian
        if (!empty($data['document_receive_date'])) {
            $data['document_receive_date'] = Jalalian::fromFormat('Y/m/d', $data['document_receive_date'])->toCarbon();
        }
        if (!empty($data['proposal_deadline'])) {
            $data['proposal_deadline'] = Jalalian::fromFormat('Y/m/d', $data['proposal_deadline'])->toCarbon();
        }
        if (!empty($data['visit_date'])) {
            $data['visit_date'] = Jalalian::fromFormat('Y/m/d', $data['visit_date'])->toCarbon();
        }


        // Handle PDF upload if exists
        if ($request->hasFile('pdf_path')) {
            $file = $request->file('pdf_path');
            if ($file->getClientOriginalExtension() !== 'pdf') {
                return back()->withErrors(['pdf_path' => 'فقط فایل PDF مجاز است.']);
            }
        }

        if ($request->hasFile('pdf_path')) {
            // optional: delete old file
            if ($tender->pdf_path && Storage::disk('public')->exists($tender->pdf_path)) {
                Storage::disk('public')->delete($tender->pdf_path);
            }

            $path = $request->file('pdf_path')->store('tenders', 'public');
            $tender->pdf_path = $path;
        }

        $tender->update($data);

        alert()->success('موفق', 'مناقصه با موفقیت ویرایش شد');
        
        return redirect()->route('tenders.index' , ['status' => $tender->status]);
    }

    public function destroy(Tender $tender)
    {
        // Check for related records
        if ($tender->tenderComments()->exists() || $tender->tenderControles()->exists()) {
            alert()->error('خطا', 'امکان حذف وجود ندارد. این مناقصه دارای نظرات یا کنترل‌های مرتبط است.');
            return redirect()->route('tenders.index');
        }

        $tender->delete();
        
        alert()->success('موفق', 'مناقصه حذف شد.');
        return redirect()->route('tenders.index');
    }

    public function updateStatus(Request $request, Tender $tender)
    {
        $request->validate([
            'status' => 'required|string|max:255',
        ]);

        $tender->update(['status' => $request->status]);

        alert()->success('موفق', 'وضعیت مناقصه با موفقیت بروزرسانی شد');

        return back();
    }

    public function exportHtml(Request $request)
    {
        // Get status from request, default to 'supervision' if not provided
        $status = $request->get('status', 'supervision');

        // If status is 'supervision', use 'in_progress' for the query
        $queryStatus = ($status === 'supervision') ? 'in_progress' : $status;

        $tenders = Tender::with(['tenderComments.user'])
            ->where('status', $queryStatus)
            ->orderBy('title')
            ->get();

        // Get status label for display
        $dbStatuses = [
            'approved' => 'تایید جهت برآورد',
            'rejected' => 'تایید نشده',
            'participated' => 'برآورد شده',
            'won' => 'مناقصات برنده شده',
            'lost' => 'مناقصات باخته',
            'didnt_participate' => 'شرکت نکرده',
        ];
        
        $statusLabel = $dbStatuses[$status] ?? ($status === 'supervision' ? 'در حال بررسی' : 'در حال انجام');

        return view('admin.tenders.export-html', compact('tenders', 'status', 'statusLabel'));
    }

}
