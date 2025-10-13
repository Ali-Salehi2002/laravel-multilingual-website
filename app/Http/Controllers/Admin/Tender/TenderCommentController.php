<?php

namespace App\Http\Controllers\Admin\Tender;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Tender;
use App\Models\TenderComment;
use Illuminate\Support\Facades\Auth;

class TenderCommentController extends Controller
{

    public function __construct()
    {
        // Apply permissions middleware
        $this->middleware('can:tender-comments.create')->only(['store']);
        $this->middleware('can:tender-comments.edit')->only(['update']);
        $this->middleware('can:tender-comments.delete')->only(['destroy']);
    } 

    public function store(Request $request)
    {
        $data = $request->validate([
            'tender_id' => 'required|exists:tenders,id',
            'approved' => 'required|boolean',
            'explanation' => 'nullable|string',
        ]);

        $data['user_id'] = Auth::user()->id;

        TenderComment::create($data);

        return back()->with('success', 'نظر با موفقیت ثبت شد.');
    }

    public function update(Request $request, TenderComment $tenderComment)
    {
        $data = $request->validate([
            'approved' => 'required|boolean',
            'explanation' => 'nullable|string',
        ]);

        $tenderComment->update($data);

        return back()->with('success', 'نظر بروزرسانی شد.');
    }

    public function destroy(TenderComment $tenderComment)
    {
        $tenderComment->delete();
        return back()->with('success', 'نظر حذف شد.');
    }
}
