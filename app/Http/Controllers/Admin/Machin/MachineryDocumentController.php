<?php

namespace App\Http\Controllers\Admin\Machin;

use App\Http\Controllers\Controller;
use App\Models\Machinery;
use App\Models\MachineryDocument;
use App\Models\DocumentPlace;
use App\Models\DocumentCustodyRecord;
use Illuminate\Http\Request;
use Morilog\Jalali\Jalalian;

class MachineryDocumentController extends Controller
{
    /**
     * Display all machineries for document management.
     */
    public function allMachineries()
    {
        $machineries = Machinery::withCount('documents')->paginate(15);
        
        return view('admin.machineries.documents.all', compact('machineries'));
    }

    /**
     * Display documents for a specific machinery.
     */
    public function index(Machinery $machinery)
    {
        $documents = $machinery->documents()->with(['documentPlace', 'latestCustodyRecord'])->get();
        $documentPlaces = DocumentPlace::all();
        $documentTypes = config('machinery_documents.document_types', []);

        return view('admin.machineries.documents.index', compact('machinery', 'documents', 'documentPlaces', 'documentTypes'));
    }

    /**
     * Show the form for creating a new document.
     */
    public function create(Machinery $machinery)
    {
        $documentPlaces = DocumentPlace::all();
        $documentTypes = config('machinery_documents.document_types', []);
        
        return view('admin.machineries.documents.create', compact('machinery', 'documentPlaces', 'documentTypes'));
    }

    /**
     * Store a new document for machinery.
     */
    public function store(Request $request, Machinery $machinery)
    {
        $validated = $request->validate([
            'document_name' => 'required|string|max:255',
            'document_place_id' => 'nullable|exists:document_places,id',
            'notes' => 'nullable|string',
        ]);

        $machinery->documents()->create($validated);

        return redirect()->route('machineries.documents.index', $machinery)->with('success', 'مدرک با موفقیت ثبت شد.');
    }

    /**
     * Show the form for editing a document.
     */
    public function edit(Machinery $machinery, MachineryDocument $document)
    {
        $documentPlaces = DocumentPlace::all();
        $documentTypes = config('machinery_documents.document_types', []);
        
        return view('admin.machineries.documents.edit', compact('machinery', 'document', 'documentPlaces', 'documentTypes'));
    }

    /**
     * Update a machinery document.
     */
    public function update(Request $request, Machinery $machinery, MachineryDocument $document)
    {
        $validated = $request->validate([
            'document_name' => 'required|string|max:255',
            'document_place_id' => 'nullable|exists:document_places,id',
            'notes' => 'nullable|string',
        ]);

        $document->update($validated);

        return redirect()->route('machineries.documents.index', $machinery)->with('success', 'مدرک با موفقیت به‌روزرسانی شد.');
    }

    /**
     * Delete a machinery document.
     */
    public function destroy(Machinery $machinery, MachineryDocument $document)
    {
        // Check if document has custody records
        if ($document->custodyRecords()->exists()) {
            alert()->error('خطا', 'امکان حذف وجود ندارد. این مدرک دارای سوابق امانت است.');
            return redirect()->route('machineries.documents.index', $machinery);
        }

        $document->delete();

        alert()->success('موفق', 'مدرک با موفقیت حذف شد.');
        return redirect()->route('machineries.documents.index', $machinery);
    }

    /**
     * Display custody records for a specific document.
     */
    public function custodyIndex(Machinery $machinery, MachineryDocument $document)
    {
        $custodyRecords = $document->custodyRecords()->orderBy('delivery_date', 'desc')->get();

        return view('admin.machineries.documents.custody', compact('machinery', 'document', 'custodyRecords'));
    }

    /**
     * Show the form for creating a new custody record.
     */
    public function custodyCreate(Machinery $machinery, MachineryDocument $document)
    {
        return view('admin.machineries.documents.custody-create', compact('machinery', 'document'));
    }

    /**
     * Store a new custody record for a document.
     */
    public function custodyStore(Request $request, Machinery $machinery, MachineryDocument $document)
    {
        $validated = $request->validate([
            'delivered_to' => 'required|string|max:255',
            'delivery_date' => 'required|string',
            'return_date' => 'nullable|string',
            'status' => 'required|in:تحویل شده,برگشت داده شده',
            'notes' => 'nullable|string',
        ]);

        // Convert Jalali dates to Gregorian with error handling
        try {
            $validated['delivery_date'] = Jalalian::fromFormat('Y/m/d', $validated['delivery_date'])->toCarbon()->format('Y-m-d');
            
            if (!empty($validated['return_date'])) {
                $validated['return_date'] = Jalalian::fromFormat('Y/m/d', $validated['return_date'])->toCarbon()->format('Y-m-d');
            }
        } catch (\Exception $e) {
            return back()->withErrors(['delivery_date' => 'فرمت تاریخ نامعتبر است. از فرمت YYYY/MM/DD استفاده کنید.'])->withInput();
        }

        $document->custodyRecords()->create($validated);

        return redirect()->route('machineries.documents.custody.index', [$machinery, $document])->with('success', 'رکورد امانت با موفقیت ثبت شد.');
    }

    /**
     * Show the form for editing a custody record.
     */
    public function custodyEdit(Machinery $machinery, MachineryDocument $document, DocumentCustodyRecord $custodyRecord)
    {
        return view('admin.machineries.documents.custody-edit', compact('machinery', 'document', 'custodyRecord'));
    }

    /**
     * Update a custody record.
     */
    public function custodyUpdate(Request $request, Machinery $machinery, MachineryDocument $document, DocumentCustodyRecord $custodyRecord)
    {
        $validated = $request->validate([
            'delivered_to' => 'required|string|max:255',
            'delivery_date' => 'required|string',
            'return_date' => 'nullable|string',
            'status' => 'required|in:تحویل شده,برگشت داده شده',
            'notes' => 'nullable|string',
        ]);

        // Convert Jalali dates to Gregorian with error handling
        try {
            $validated['delivery_date'] = Jalalian::fromFormat('Y/m/d', $validated['delivery_date'])->toCarbon()->format('Y-m-d');
            
            if (!empty($validated['return_date'])) {
                $validated['return_date'] = Jalalian::fromFormat('Y/m/d', $validated['return_date'])->toCarbon()->format('Y-m-d');
            }
        } catch (\Exception $e) {
            return back()->withErrors(['delivery_date' => 'فرمت تاریخ نامعتبر است. از فرمت YYYY/MM/DD استفاده کنید.'])->withInput();
        }

        $custodyRecord->update($validated);

        return redirect()->route('machineries.documents.custody.index', [$machinery, $document])->with('success', 'رکورد امانت با موفقیت به‌روزرسانی شد.');
    }

    /**
     * Delete a custody record.
     */
    public function custodyDestroy(Machinery $machinery, MachineryDocument $document, DocumentCustodyRecord $custodyRecord)
    {
        $custodyRecord->delete();

        return redirect()->route('machineries.documents.custody.index', [$machinery, $document])->with('success', 'رکورد امانت با موفقیت حذف شد.');
    }

    /**
     * Mark a custody record as returned.
     */
    public function markAsReturned(Request $request, Machinery $machinery, MachineryDocument $document, DocumentCustodyRecord $custodyRecord)
    {
        // Use current date for marking as returned
        $returnDate = now()->format('Y-m-d');

        $custodyRecord->markAsReturned($returnDate);

        return redirect()->route('machineries.documents.custody.index', [$machinery, $document])->with('success', 'مدرک به عنوان برگشت داده شده علامت‌گذاری شد.');
    }
}

