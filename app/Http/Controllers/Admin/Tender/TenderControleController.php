<?php

namespace App\Http\Controllers\Admin\Tender;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tender;
use App\Models\TenderControle;

class TenderControleController extends Controller
{
    public function show(Tender $tender)
    {
        if (!in_array($tender->status, ['approved', 'participated', 'won', 'lost', 'didnt_participate'])) {
            abort(403, 'این مناقصه در مرحله قابل کنترل نیست.');
        }

        $controle = $tender->tenderControle ?? new TenderControle();

        return view('admin.tenders.controle.show', compact('tender', 'controle'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tender_id' => 'required|exists:tenders,id',
            'status' => 'required|in:documents_received,under_review',
            'documents_explanation' => 'nullable|string|max:1000',
            'stage2_decision' => 'nullable|in:estimated,didnt_participate',
            'result' => 'nullable|in:won,lost',
            'result_explanation' => 'nullable|string|max:1000',
            'assigned_inspectors' => 'nullable|array',
            'assigned_inspectors.*' => 'nullable|string|max:255',
        ]);

        $data = $this->processControleData($validated);
        
        $tender = Tender::findOrFail($validated['tender_id']);
        
        $tender->tenderControle()->updateOrCreate(
            ['tender_id' => $tender->id],
            $data
        );

        $this->updateTenderStatus($tender, $data);
        
        alert()->success('موفق', 'تغییر شما با موفقیت ثبت شد');

        return back();
    }

    public function update(Request $request, TenderControle $tender_controle)
    {
        $validated = $request->validate([
            'status' => 'required|in:documents_received,under_review',
            'documents_explanation' => 'nullable|string|max:1000',
            'stage2_decision' => 'nullable|in:estimated,didnt_participate',
            'result' => 'nullable|in:won,lost',
            'result_explanation' => 'nullable|string|max:1000',
            'assigned_inspectors' => 'nullable|array',
            'assigned_inspectors.*' => 'nullable|string|max:255',
        ]);

        $data = $this->processControleData($validated);
        
        $tender_controle->update($data);
        
        $this->updateTenderStatus($tender_controle->tender, $data);

        alert()->success('موفق', 'تغییر شما با موفقیت ثبت شد');

        return back();
    }

    /**
     * Process the tender controle data based on the stage decisions
     * 
     * Logic:
     * - Stage 1: status is 'documents_received' or 'under_review'
     * - Stage 2: 
     *   - If 'estimated': status becomes 'estimated', result can be null/won/lost
     *   - If 'didnt_participate': status becomes 'documents_received', result is 'didnt_participate'
     */
    private function processControleData(array $validated): array
    {
        $data = [
            'status' => $validated['status'],
            'documents_explanation' => $validated['documents_explanation'] ?? null,
            'result' => null,
            'result_explanation' => $validated['result_explanation'] ?? null,
            'assigned_inspectors' => $this->processInspectors($validated['assigned_inspectors'] ?? null),
        ];

        // Handle Stage 2 Decision
        if (isset($validated['stage2_decision'])) {
            if ($validated['stage2_decision'] === 'estimated') {
                // Status becomes 'estimated' and result can be won/lost/null
                $data['status'] = 'estimated';
                $data['result'] = $validated['result'] ?? null;
            } elseif ($validated['stage2_decision'] === 'didnt_participate') {
                // Status goes back to 'documents_received' and result is 'didnt_participate'
                $data['status'] = 'documents_received';
                $data['result'] = 'didnt_participate';
            }
        }

        return $data;
    }

    /**
     * Process assigned inspectors array
     */
    private function processInspectors(?array $inspectors): ?array
    {
        if (!$inspectors) {
            return null;
        }

        $filtered = array_values(array_filter($inspectors, fn($val) => !empty($val)));
        
        return empty($filtered) ? null : $filtered;
    }

    /**
     * Update tender status based on controle data
     */
    private function updateTenderStatus(Tender $tender, array $controleData): void
    {
        // Priority 1: If result is set, use it directly
        if (!empty($controleData['result'])) {
            $tender->status = match($controleData['result']) {
                'won' => 'won',
                'lost' => 'lost',
                'didnt_participate' => 'didnt_participate',
                default => $tender->status
            };
        } 
        // Priority 2: Based on controle status
        else {
            $tender->status = match($controleData['status']) {
                'estimated' => 'participated',
                'under_review' => 'approved',
                'documents_received' => 'approved',
                default => $tender->status
            };
        }

        $tender->save();
    }

    public function reviewed(Request $request)
    {
            $tenders = Tender::with(['tenderComments' => function ($query) {
            $query->select('id', 'tender_id', 'user_id', 'approved', 'explanation', 'created_at')
                ->whereIn('id', function ($subQuery) {
                    $subQuery->selectRaw('MAX(id)')
                            ->from('tender_comments')
                            ->groupBy('user_id', 'tender_id');
                })
                ->latest('created_at');
        }, 'tenderComments.user'])
        ->where('status', 'in_progress')
        ->orderBy(request('sort', 'title'), request('direction', 'asc'))
        ->paginate(10);

        return view('admin.tenders.reviewed', compact('tenders'));
    }  

    public function getInspectors()
    {
        // Get all assigned inspectors from previous tender controls
        $inspectors = TenderControle::whereNotNull('assigned_inspectors')
            ->get()
            ->pluck('assigned_inspectors')
            ->flatten()
            ->filter()
            ->unique()
            ->values();

        return response()->json($inspectors);
    }

}
