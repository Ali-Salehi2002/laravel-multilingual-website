<?php

namespace App\Http\Controllers;

use App\Models\ClientOrder;
use Illuminate\Http\Request;
use Kavenegar;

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

        try {
            // 🔹 Send SMS to client (assuming 'phone' exists in validated)
            if (!empty($validated['phone_number'])) {
                Kavenegar::VerifyLookup(
                    $validated['phone_number'],
                    $validated['name'],
                    null,
                    null,
                    "user-order-pishro"
                );
            }

            // 🔹 Send SMS to fixed numbers
            $fixedNumbers = ['09129730982', '09173221074', '09171380304'];

            foreach ($fixedNumbers as $number) {
                Kavenegar::VerifyLookup(
                    $number,
                    $validated['name'],
                    $validated['company_name'],
                    null,
                    "notify-user-order-pishro"
                );
            }

        } catch (\Exception $e) {
            // log or ignore
            \Log::error("SMS sending failed: " . $e->getMessage());
        }

        // Redirect back with success message
        return redirect()->back()->with('success', 'سفارش شما با موفقیت ثبت شد.');
    }
}
