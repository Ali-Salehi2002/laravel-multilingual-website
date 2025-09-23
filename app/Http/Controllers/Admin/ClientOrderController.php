<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientOrder;
use Illuminate\Http\Request;

class ClientOrderController extends Controller
{ 
    
    public function __construct()
    {
        // 🔐 Apply middleware based on permission names
        $this->middleware('can:show-client_orders')->only(['index', 'show']);
        $this->middleware('can:delete-client_orders')->only(['destroy']);
    }
    
    public function index()
    {
        $orders = ClientOrder::latest()->paginate(15);
        return view('admin.client_orders.index', compact('orders'));
    }

    // Show single order
    public function show(ClientOrder $client_order)
    {
        return view('admin.client_orders.show', compact('client_order'));
    }

    // Delete order
    public function destroy(ClientOrder $client_order)
    {
        $client_order->delete();
        return redirect()->route('client_orders.index')
                         ->with('success', 'سفارش با موفقیت حذف شد.');
    }
}
