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

        alert()->success('موفق', 'نظر شما با موفقیت ثبت شد');

        return back();
    }

    public function update(Request $request, TenderComment $tenderComment)
    {
        $data = $request->validate([
            'approved' => 'required|boolean',
            'explanation' => 'nullable|string',
        ]);

        $tenderComment->update($data);

        alert()->success('موفق', 'نظر شما با موفقیت بروزرسانی شد');

        return back();
    }

    public function destroy(TenderComment $tenderComment)
    {
        $tenderComment->delete();

        alert()->warning('موفق', 'نظر حذف شد');
        return back();
    }
}
