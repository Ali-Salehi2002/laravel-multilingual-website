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
        if (!in_array($tender->status, ['approved', 'participated', 'won'])) {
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
        ]);

        // Convert empty string to null for 'won' field
        $data['won'] = $data['won'] === '' ? null : $data['won'];

        $tender = Tender::findOrFail($data['tender_id']);

        $tender->tenderControle()->updateOrCreate(
            ['tender_id' => $tender->id],
            $data
        );

        // Determine tender status based on your logic
        if ($data['documents_sent'] == 0) {
            $tender->status = 'approved';
        } else {
            if ($data['won'] === 1) {
                $tender->status = 'won';
            } elseif ($data['won'] === 0) {
                $tender->status = 'lost';
            } else {
                $tender->status = 'participated';
            }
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
        ]);

        // Convert empty string to null for 'won' field
        $data['won'] = $data['won'] === '' ? null : $data['won'];

        $tender_controle->update($data);
        $tender = $tender_controle->tender;

        // Determine tender status based on your logic
        if ($data['documents_sent'] == 0) {
            $tender->status = 'approved';
        } else {
            if ($data['won'] == 1) {
                $tender->status = 'won';
            } elseif ($data['won'] == 0) {
                $tender->status = 'lost';
            } else {
                $tender->status = 'participated';
            }
        }

        $tender->save();

        alert()->success('موفق', 'تغییر شما با موفقیت ثبت شد');

        return back();
    }

}
