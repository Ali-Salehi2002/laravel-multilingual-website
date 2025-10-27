<?php

namespace App\Http\Controllers\Admin\Tender;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tender;

class TenderGuaranteeController extends Controller
{
    public function __construct()
    {
        // Apply permissions middleware
        $this->middleware('can:Management-of-guarantees');
    }

    /**
     * Display the guarantee control page for a specific tender
     */
    public function show(Tender $tender)
    {
        // Check if tender is in approved or participated status
        if (!in_array($tender->status, ['approved', 'participated', 'won', 'lost', 'didnt_participate'])) {
            abort(403, 'این مناقصه در مرحله قابل کنترل ضمانت نامه نیست.');
        }

        return view('admin.tenders.guarantee.show', compact('tender'));
    }

    /**
     * Update guarantee letter status and comment
     */
    public function update(Request $request, Tender $tender)
    {
        $validated = $request->validate([
            'guarantee_letter' => 'required|boolean',
            'guarantee_letter_comment' => 'nullable|string|max:2000',
        ]);

        $tender->update($validated);

        alert()->success('موفق', 'ضمانت نامه با موفقیت به‌روزرسانی شد');

        return back();
    }
}

