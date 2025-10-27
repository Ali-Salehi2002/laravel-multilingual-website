<?php

namespace App\Http\Controllers;

use App\Models\ClientOrder;
use App\Models\ProductForSale;
use Illuminate\Http\Request;
use Kavenegar;

class ClientOrderController extends Controller
{
  public function create()
    {
        $products = ProductForSale::all(); 

        return view('client_order' , compact('products'));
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
        $order = ClientOrder::create($validated);

        // Now you can generate the link
        $orderLink = url('/admin/client_orders/' . $order->id);
  
        try {
            // 🔹 Send SMS to client
            if (!empty($validated['phone_number'])) {
                $clientName = !empty(trim($validated['name']))
                    ? trim($validated['name'])
                    : 'نامشخص';
 
                $clientMessage = "سلام {$clientName} عزیز\n";
                $clientMessage .= "سفارش شما با موفقیت ثبت شد.\n";
                $clientMessage .= "به زودی کارشناسان ما با شما تماس خواهند گرفت.\n";
                $clientMessage .= "پیشرو راه صنعت ساحل";

                Kavenegar::Send(
                    config('kavenegar.sender'),
                    $validated['phone_number'],
                    $clientMessage
                );
            }

            // 🔹 Send SMS to fixed numbers 
            $fixedNumbers = ['09129730982', '09173221074', '09171380340'];

            foreach ($fixedNumbers as $number) {
                $customerName = !empty(trim($validated['name']))
                    ? trim($validated['name'])
                    : 'نامشخص';

                $companyName = !empty(trim($validated['company_name']))
                    ? trim($validated['company_name'])
                    : 'نامشخص';
 
                $adminMessage = "سفارش جدید ثبت شد\n";
                $adminMessage .= "نام: {$customerName}\n";
                $adminMessage .= "شرکت: {$companyName}\n";
                $adminMessage .= "لینک: {$orderLink}\n";
                $adminMessage .= "پیشرو راه صنعت ساحل";

                Kavenegar::Send(
                    config('kavenegar.sender'),
                    $number,
                    $adminMessage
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
