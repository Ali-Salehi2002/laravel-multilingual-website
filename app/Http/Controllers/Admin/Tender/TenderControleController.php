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
        if (!in_array($tender->status, ['approved', 'participated', 'won' ,'lost' ])) {
            abort(403, 'این مناقصه در مرحله قابل کنترل نیست.');
        }

        $controle = $tender->tenderControle ?? new TenderControle();

        return view('admin.tenders.controle.show', compact('tender', 'controle'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tender_id' => 'required|exists:tenders,id',
            'documents_sent' => 'required|boolean',
            'documents_explanation' => 'nullable|string|max:1000',
            'won' => 'nullable|boolean', // This allows null, true (1), or false (0)
            'won_explanation' => 'nullable|string|max:1000',
             'status' => 'required|in:دریافت اسناد,در دست برسی',
        ]);

        $data['documents_sent'] = isset($data['documents_sent']) ? (int) $data['documents_sent'] : null;
        $data['won'] = isset($data['won']) ? (int) $data['won'] : null;

        $data['won'] = $data['won'] ?? null;

        $tender = Tender::findOrFail($data['tender_id']);

        $tender->tenderControle()->updateOrCreate(
            ['tender_id' => $tender->id],
            $data
        );

        // New status logic
        // Priority: won/lost, then participated/approved
        if ($data['won'] === 1) {
            $tender->status = 'won';
        } elseif ($data['won'] === 0) {
            $tender->status = 'lost';
        } elseif ($data['won'] === null && $data['documents_sent'] == 0) {
            $tender->status = 'approved';
        } elseif ($data['won'] === null && $data['documents_sent'] == 1) {
            $tender->status = 'participated';
        }
        
        $tender->save();
        
        alert()->success('موفق', 'تغییر شما با موفقیت ثبت شد');

        return back();
    }

    public function update(Request $request, TenderControle $tender_controle)
    {
        $data = $request->validate([
            'documents_sent' => 'required|boolean',
            'documents_explanation' => 'nullable|string|max:1000',
            'won' => 'nullable|boolean',
            'won_explanation' => 'nullable|string|max:1000',
            'status' => 'required|in:دریافت اسناد,در دست برسی',
        ]);

        $data['documents_sent'] = isset($data['documents_sent']) ? (int) $data['documents_sent'] : null;
        $data['won'] = isset($data['won']) ? (int) $data['won'] : null;

        $data['won'] = $data['won'] ?? null;

        $tender_controle->update($data);
        $tender = $tender_controle->tender;

        // New status logic
        // Priority: won/lost, then participated/approved
        if ($data['won'] === 1) {
            $tender->status = 'won';
        } elseif ($data['won'] === 0) {
            $tender->status = 'lost';
        } elseif ($data['won'] === null && $data['documents_sent'] == 0) {
            $tender->status = 'approved';
        } elseif ($data['won'] === null && $data['documents_sent'] == 1) {
            $tender->status = 'participated';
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

}
