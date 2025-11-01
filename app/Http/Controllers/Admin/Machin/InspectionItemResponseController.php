<?php

namespace App\Http\Controllers\Admin\Machin;

use App\Http\Controllers\Controller;
use App\Models\InspectionItemResponse;
use Illuminate\Http\Request;

class InspectionItemResponseController extends Controller
{
    public function update(Request $request, InspectionItemResponse $inspectionItemResponse)
    {
        $validated = $request->validate([
            'is_checked' => 'required|boolean',
            'description' => 'nullable|string',
        ]);

        $inspectionItemResponse->update($validated);

        return back()->with('success', 'Item response updated successfully.');
    }
}
