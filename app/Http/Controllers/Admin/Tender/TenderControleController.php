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
        $data = $request->validate([
            'tender_id' => 'required|exists:tenders,id',
            'status' => 'required|in:documents_received,under_review,estimated',
            'documents_explanation' => 'nullable|string|max:1000',
            'result' => 'nullable|in:won,lost,didnt_participate',
            'result_explanation' => 'nullable|string|max:1000',
            'assigned_inspectors' => 'nullable|array',
            'assigned_inspectors.*' => 'nullable|string|max:255',
        ]);
        
        // Filter out empty values from assigned_inspectors and set to null if empty
        if (isset($data['assigned_inspectors'])) {
            $data['assigned_inspectors'] = array_values(array_filter($data['assigned_inspectors'], fn($val) => !empty($val)));
            if (empty($data['assigned_inspectors'])) {
                $data['assigned_inspectors'] = null;
            }
        }

        $tender = Tender::findOrFail($data['tender_id']);

        $tender->tenderControle()->updateOrCreate(
            ['tender_id' => $tender->id],
            $data
        );

        // Update tender status based on result
        if (isset($data['result'])) {
            if ($data['result'] === 'won') {
                $tender->status = 'won';
            } elseif ($data['result'] === 'lost') {
                $tender->status = 'lost';
            } elseif ($data['result'] === 'didnt_participate') {
                $tender->status = 'didnt_participate';
            }
        } else {
            // When no result is set, use status-based logic
            if ($data['status'] === 'estimated') {
                $tender->status = 'participated';
            } else {
                $tender->status = 'approved';
            }
        }
        
        $tender->save();
        
        alert()->success('موفق', 'تغییر شما با موفقیت ثبت شد');

        return back();
    }

    public function update(Request $request, TenderControle $tender_controle)
    {
        $data = $request->validate([
            'status' => 'required|in:documents_received,under_review,estimated',
            'documents_explanation' => 'nullable|string|max:1000',
            'result' => 'nullable|in:won,lost,didnt_participate',
            'result_explanation' => 'nullable|string|max:1000',
            'assigned_inspectors' => 'nullable|array',
            'assigned_inspectors.*' => 'nullable|string|max:255',
        ]);
        
        // Filter out empty values from assigned_inspectors and set to null if empty
        if (isset($data['assigned_inspectors'])) {
            $data['assigned_inspectors'] = array_values(array_filter($data['assigned_inspectors'], fn($val) => !empty($val)));
            if (empty($data['assigned_inspectors'])) {
                $data['assigned_inspectors'] = null;
            }
        }

        $tender_controle->update($data);
        $tender = $tender_controle->tender;

        // Update tender status based on result
        if (isset($data['result'])) {
            if ($data['result'] === 'won') {
                $tender->status = 'won';
            } elseif ($data['result'] === 'lost') {
                $tender->status = 'lost';
            } elseif ($data['result'] === 'didnt_participate') {
                $tender->status = 'didnt_participate';
            }
        } else {
            // When no result is set, use status-based logic
            if ($data['status'] === 'estimated') {
                $tender->status = 'participated';
            } else {
                $tender->status = 'approved';
            }
        }

        $tender->save();

        alert()->success('موفق', 'تغییر شما با موفقیت ثبت شد');

        return back();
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
