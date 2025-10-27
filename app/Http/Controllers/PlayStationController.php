<?php

namespace App\Http\Controllers;

use App\Models\PlayStation;
use Illuminate\Http\Request;

class PlayStationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $devices = PlayStation::all();
        return view('admin.playstation.list', compact('devices'));
    }
    public function index2()
    {
        $devices = PlayStation::all();
        return view('dashboard', compact('devices'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.playstation.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name" => 'required|string|max:255',
            "model" => 'required|string|max:255',
            "hourly_rate" => 'required|numeric|min:0',
            'device_ip' => 'nullable|ip',
            'mac_address' => 'nullable|string',
        ]);
        $device = PlayStation::create([
            'name' => $request->name,
            'model' => $request->model,
            'hourly_rate' => $request->hourly_rate,
            'device_ip'   => $request->device_ip,
            'mac_address' => $request->mac_address,
        ]);
        $device->save();
        return redirect()->route('get_devices')->with('status', 'new device created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $device = PlayStation::find($id);
        return view('admin.playstation.edit', compact('device'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $device = PlayStation::find($id);
        $request->validate([
            "name" => 'required|string|max:255',
            "model" => 'required|string|max:255',
            "hourly_rate" => 'required|numeric|min:0',
         'device_ip' => 'nullable|ip',
            'mac_address' => 'nullable|string',
        ]);

        $device->update([
            'name' => $request->name,
            'model' => $request->model,
            'hourly_rate' => $request->hourly_rate,
            'device_ip'   => $request->device_ip,
            'mac_address' => $request->mac_address,
        ]);
        $device->save();
        return redirect()->route('get_devices')->with('status', 'device update successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)

    {
        $device = PlayStation::find($id);
        $device->delete();
        return redirect()->route('get_devices')->with('status', ' device delete successfully');
    }
}
