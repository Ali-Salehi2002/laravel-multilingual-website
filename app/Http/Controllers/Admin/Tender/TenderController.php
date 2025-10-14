<?php

namespace App\Http\Controllers\Admin\Tender;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Tender;
use Morilog\Jalali\Jalalian;
use Illuminate\Support\Facades\Storage;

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
        $query = Tender::query();

        // Sorting logic (default: document_receive_date DESC)
        $sort = $request->get('sort', 'document_receive_date');
        $direction = $request->get('direction', 'desc');

        if (in_array($sort, ['title', 'employer', 'amount', 'document_receive_date', 'proposal_deadline'])) {
            $query->orderBy($sort, $direction);
        }

        $tenders = $query->paginate(10)->appends([
            'sort' => $sort,
            'direction' => $direction,
        ]);

        return view('admin.tenders.index', compact('tenders'));
    }

    public function create()
    {
        return view('admin.tenders.create');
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
        ]);

        // Convert Jalali dates to Gregorian
        if (!empty($data['document_receive_date'])) {
            $data['document_receive_date'] = Jalalian::fromFormat('Y/m/d', $data['document_receive_date'])->toCarbon();
        }
        if (!empty($data['proposal_deadline'])) {
            $data['proposal_deadline'] = Jalalian::fromFormat('Y/m/d', $data['proposal_deadline'])->toCarbon();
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
        
        // Eager-load comments with users
        $tender->load('comments.user');

        // Get current user's comment if exists
        $userComment = $tender->comments->firstWhere('user_id', auth()->user()->id);

        return view('admin.tenders.show', compact('tender', 'userComment','previousStatuses'));
    }

    public function edit(Tender $tender)
    {
        return view('admin.tenders.edit', compact('tender'));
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
        
        return redirect()->route('tenders.index');
    }

    public function destroy(Tender $tender)
    {
        $tender->delete();
        return redirect()->route('tenders.index')->with('success', 'مناقصه حذف شد.');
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

}
