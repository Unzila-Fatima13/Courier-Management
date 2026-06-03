<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agent;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{
    // VIEW ALL
    public function index()
    {
        $agents = Agent::all();
        return view('admin.agentview', compact('agents'));
    }

    // CREATE FORM
    public function create()
    {
        return view('admin.create');
    }

    // STORE (FIXED + SAFE)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:agents,email',
            'password' => 'required|min:3',
            'city' => 'required',
            'phone' => 'required',
        ]);

        Agent::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'city' => $request->city,
            'phone' => $request->phone,
        ]);

        return redirect()
            ->route('admin.agentview')
            ->with('success', 'Agent Added Successfully!');
    }

    // EDIT
    public function edit($id)
    {
        $agent = Agent::find($id);

        if (!$agent) {
            return redirect()
                ->route('admin.agentview')
                ->with('error', 'Agent not found!');
        }

        return view('admin.edit', compact('agent'));
    }

    // UPDATE (FIXED)
    public function update(Request $request, $id)
    {
        $agent = Agent::find($id);

        if (!$agent) {
            return redirect()
                ->route('admin.agentview')
                ->with('error', 'Agent not found!');
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:agents,email,' . $id,
            'city' => 'required',
            'phone' => 'required',
        ]);

        $agent->update([
            'name' => $request->name,
            'email' => $request->email,
            'city' => $request->city,
            'phone' => $request->phone,
        ]);

        return redirect()
            ->route('admin.agentview')
            ->with('success', 'Agent Updated Successfully!');
    }

    // DELETE (SAFE)
    public function delete($id)
    {
        $agent = Agent::find($id);

        if (!$agent) {
            return back()->with('error', 'Agent not found!');
        }

        $agent->delete();

        return back()->with('success', 'Agent Deleted Successfully!');
    }
}