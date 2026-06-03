<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgentPanelController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        return view('agent.dashboard', [
            'total' => Shipment::count(),
            'pending' => Shipment::where('status','Pending')->count(),
            'transit' => Shipment::where('status','In Transit')->count(),
            'delivered' => Shipment::where('status','Delivered')->count(),
        ]);
    }

    // View all shipments
    public function shipments(Request $request)
    {
        $query = Shipment::query();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->city) {
            $query->where('from_city', $request->city)
                  ->orWhere('to_city', $request->city);
        }

        $shipments = $query->get();

        return view('agent.shipments.index', compact('shipments'));
    }

    // Show form to create shipment
    public function createShipment()
    {
        return view('agent.shipments.create');
    }

    // Store new shipment
    public function storeShipment(Request $request)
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

        return redirect()->route('agent.shipments')->with('success', 'Shipment added successfully');
    }

    // Edit shipment
    public function editShipment($id)
    {
        $shipment = Shipment::findOrFail($id);
        return view('agent.shipments.edit', compact('shipment'));
    }

    // Update shipment
    public function updateShipment(Request $request, $id)
    {
        $shipment = Shipment::findOrFail($id);
        $shipment->update($request->all());

        return redirect()->route('agent.shipments')->with('success', 'Shipment updated successfully');
    }

    // Send SMS Notification (Simulation)
    public function sendSms($id)
    {
        $shipment = Shipment::findOrFail($id);
        
        // Simulating SMS logic here
        // e.g., "Dear " . $shipment->receiver_name . ", your shipment " . $shipment->tracking_number . " is " . $shipment->status;

        return back()->with('success', 'SMS Notification sent successfully to ' . $shipment->receiver_phone);
    }
}
