<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShipmentController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        return view('admin.index', [
            'total' => Shipment::count(),
            'pending' => Shipment::where('status','Pending')->count(),
            'transit' => Shipment::where('status','In Transit')->count(),
            'delivered' => Shipment::where('status','Delivered')->count(),
        ]);
    }

    // Show form
    public function create()
    {
        return view('admin.add_shipment');
    }

    // Store data
    public function store(Request $request)
    {
        Shipment::create([
            'tracking_number' => 'TRK'.rand(100000,999999),

            'sender_name' => $request->sender_name,
            'sender_phone' => $request->sender_phone,
            'sender_address' => $request->sender_address,

            'receiver_name' => $request->receiver_name,
            'receiver_phone' => $request->receiver_phone,
            'receiver_address' => $request->receiver_address,

            'from_city' => $request->from_city,
            'to_city' => $request->to_city,

            'type' => $request->type,
            'weight' => $request->weight,
            'charges' => $request->charges,

            'status' => 'Pending',
        ]);

        return redirect()->route('shipment.index');
    }

    // View all
    public function index(Request $request)
    {
        $query = Shipment::query();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->city) {
            $query->where('from_city', $request->city)
                  ->orWhere('to_city', $request->city);
        }

        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        $shipments = $query->get();

        return view('admin.view_shipment', compact('shipments'));
    }

    // Edit
    public function edit($id)
    {
        $shipment = Shipment::find($id);
        return view('admin.edit_shipment', compact('shipment'));
    }

    // Update
    public function update(Request $request, $id)
    {
        $shipment = Shipment::find($id);

        $shipment->update($request->all());

        return redirect()->route('shipment.index');
    }

    // Delete
    public function delete($id)
    {
        Shipment::find($id)->delete();
        return back();
    }
//print
    public function print($id)
{
    $shipment = Shipment::findOrFail($id);
    return view('admin.print', compact('shipment'));
}



public function linkCourier(Request $request)
{
    $request->validate([
        'tracking_number' => 'required'
    ]);

    // Database mein tracking number check karein
    $shipment = Shipment::where('tracking_number', $request->tracking_number)->first();

    if ($shipment) {
        // Agar pehle se link hai
        if ($shipment->user_id) {
            return back()->with('error', ' courier is already linked.');
        }

        // User ID update karein
        $shipment->user_id = Auth::id();
        $shipment->save();

        return back()->with('success', 'Courier successfully!');
    }

    return back()->with('error', 'wrong tracking number.');
}



public function customerIndex()
{
    // Database se saari shipments mangwaein
    $shipments = Shipment::all(); 
    
    // admin folder ke andar customers.blade.php ko load karein
    return view('admin.customers', compact('shipments'));
}

public function trackForm()
{
    return view('tracking.form');
}

public function trackSearch(Request $request)
{
    $request->validate([
        'tracking_number' => 'required'
    ]);

    $shipment = Shipment::where('tracking_number', $request->tracking_number)->first();

    if ($shipment) {
        return view('tracking.result', compact('shipment'));
    }

    return back()->with('error', 'Tracking number not found in our records!');
}
}
