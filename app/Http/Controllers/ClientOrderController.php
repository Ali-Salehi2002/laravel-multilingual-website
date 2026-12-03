<?php

namespace App\Http\Controllers;

use App\Models\ClientOrder;
use App\Models\ProductForSale;
use App\Support\PublicContentTranslations;
use App\Support\PublicSite;
use Illuminate\Http\Request;
use Kavenegar;

class ClientOrderController extends Controller
{
    public function create(PublicContentTranslations $translator)
    {
        $this->seo()->setTitle(PublicSite::title(__('site.order.form')));

        $products = ProductForSale::all(); 

        $productTranslations = $translator->records($products, ['name']);

        return view('client_order', compact('products', 'productTranslations'));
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
        ], [], [
            'name' => __('site.order.name'),
            'company_name' => __('site.order.company_name'),
            'phone_number' => __('site.order.phone_number'),
            'product_name' => __('site.order.product_name'),
            'volume' => __('site.order.volume'),
            'description' => __('site.common.description'),
        ]);

        // Create client order
        $order = ClientOrder::create($validated);

        // Now you can generate the link
        $orderLink = url('/admin/client_orders/' . $order->id);
  
        try {
            // 🔹 Send SMS to client (assuming 'phone' exists in validated)
            if (!empty($validated['phone_number'])) {
                  $nameToken = !empty(trim($validated['name']))
                  ? preg_replace('/\s+/', '-', trim($validated['name']))
                  : 'نامشخص';
 
                Kavenegar::VerifyLookup(
                    $validated['phone_number'],
                    $nameToken,
                    null,
                    null,
                    "user-order-pishro"
                );
            }

            // 🔹 Send SMS to fixed numbers 
            $fixedNumbers = ['09129730982', '09173221074', '09171380340'];

            foreach ($fixedNumbers as $number) {
                $nameToken = !empty(trim($validated['name']))
                ? preg_replace('/\s+/', '-', trim($validated['name']))
                : 'نامشخص';

                $companyToken = !empty(trim($validated['company_name']))
                ? preg_replace('/\s+/', '-', trim($validated['company_name']))
                : 'نامشخص';
 
                Kavenegar::VerifyLookup(
                    $number,
                    $nameToken,
                    $companyToken,
                    $orderLink,
                    "notify-user-order-pishro"
                );
            }

        } catch (\Exception $e) {
            // log or ignore
            \Log::error("SMS sending failed: " . $e->getMessage());
        }

        // Redirect back with success message
        return redirect(PublicSite::route('client_orders.create'))->with('success', __('site.order.success'));
    }
}
