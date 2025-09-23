<?php

namespace App\Http\Controllers;

use App\Models\ClientOrder;
use Illuminate\Http\Request;

class ClientOrderController extends Controller
{
  public function create()
    {
        return view('client_order');
    }

    /**
     * Store the form data.
     */
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'phone_number' => 'required|string|max:20',
            'product_name' => 'required|string|max:255',
            'volume'       => 'nullable|string|max:255',
            'description'  => 'nullable|string',
        ]);

        // Create client order
        ClientOrder::create($validated);

        // Redirect back with success message
        return redirect()->back()->with('success', 'سفارش شما با موفقیت ثبت شد.');
    }
}
