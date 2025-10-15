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
        if ( $tender->status !== 'approved') {
            abort(403, 'این مناقصه هنوز تایید نشده است.');
        }

        $controle = $tender->tenderControle ?? new TenderControle();

        return view('admin.tenders.controle.show', compact('tender', 'controle'));
    }

    public function store(Request $request, Tender $tender)
    {
        $request->validate([
            'documents_sent' => 'required|boolean',
            'documents_explanation' => 'nullable|string|max:1000',
            'won' => 'required|boolean',
            'won_explanation' => 'nullable|string|max:1000',
        ]);

        // Use the tender->tenderControle relationship to create or update
        if ($tender->tenderControle) {
            // Update existing record
            $tender->tenderControle->update($request->only([
                'documents_sent',
                'documents_explanation',
                'won',
                'won_explanation',
            ]));
        } else {
            // Create new record
            $tender->tenderControle()->create($request->only([
                'documents_sent',
                'documents_explanation',
                'won',
                'won_explanation',
            ]));
        }

        return redirect()->route('tenders.controle.show', $tender);
    }

    public function destroy(TenderControle $controle)
    {
        $controle->delete();
        return redirect()->back()->with('success', 'اطلاعات کنترل مناقصه حذف شد.');
    }
}
