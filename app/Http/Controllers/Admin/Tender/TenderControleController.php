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
        if (!in_array($tender->status, ['approved', 'participated', 'won' ,'lost' ,'not_participated' ])) {
            abort(403, 'این مناقصه در مرحله قابل کنترل نیست.');
        }

        $controle = $tender->tenderControle ?? new TenderControle();

        return view('admin.tenders.controle.show', compact('tender', 'controle'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tender_id' => 'required|exists:tenders,id',
            'documents_status' => 'nullable|string',
            'documents_status_explanation' => 'nullable|string|max:1000',
            'participation_status' => 'nullable|string',
            'participation_status_explanation' => 'nullable|string|max:1000',
            'final_result' => 'nullable|string',
            'final_result_explanation' => 'nullable|string|max:1000',
        ]);

        $tender = Tender::findOrFail($data['tender_id']);

        foreach (['documents_status','participation_status','final_result'] as $nullableField) {
            if (array_key_exists($nullableField, $data) && $data[$nullableField] === '') {
                $data[$nullableField] = null;
            }
        }

        $tender->tenderControle()->updateOrCreate(
            ['tender_id' => $tender->id],
            $data
        );

        if (($data['final_result'] ?? null) === 'برنده شده') {
            $tender->status = 'won';
        } elseif (($data['final_result'] ?? null) === 'برنده نشده') {
            $tender->status = 'lost';
        } elseif (($data['participation_status'] ?? null) === 'شرکت نکرده') {
            $tender->status = 'not_participated';
        } elseif (($data['participation_status'] ?? null) === 'برآورد شده') {
            $tender->status = 'participated';
        }
        $tender->save();

        alert()->success('موفق', 'تغییر شما با موفقیت ثبت شد');
        return back();
    }

    public function update(Request $request, TenderControle $tender_controle)
    {
        $data = $request->validate([
            'documents_status' => 'nullable|string',
            'documents_status_explanation' => 'nullable|string|max:1000',
            'participation_status' => 'nullable|string',
            'participation_status_explanation' => 'nullable|string|max:1000',
            'final_result' => 'nullable|string',
            'final_result_explanation' => 'nullable|string|max:1000',
        ]);

        // Normalize empty strings to null BEFORE update
        foreach (['documents_status','participation_status','final_result'] as $nullableField) {
            if (array_key_exists($nullableField, $data) && $data[$nullableField] === '') {
                $data[$nullableField] = null;
            }
        }

        $tender_controle->update($data);
        $tender = $tender_controle->tender;

        if (($data['final_result'] ?? null) === 'برنده شده') {
            $tender->status = 'won';
        } elseif (($data['final_result'] ?? null) === 'برنده نشده') {
            $tender->status = 'lost';
        } elseif (($data['participation_status'] ?? null) === 'شرکت نکرده') {
            $tender->status = 'not_participated';
        } elseif (($data['participation_status'] ?? null) === 'برآورد شده') {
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
