<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Room;
use App\Models\Setting;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with(['property', 'tenant'])->get();
        $properties = Property::all();
        $default_utility = Setting::get('default_utility_bill', 0);
        return view('rooms.index', compact('rooms', 'properties', 'default_utility'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'room_name' => 'required',
            'rent_amount' => 'required|numeric',
            'utility_bill' => 'required|numeric',
            'active_yn' => 'nullable|in:Y,N',
        ]);

        $data = $request->all();
        $data['active_yn'] = $request->get('active_yn', 'Y');
        $data['internet_bill'] = 0; // No longer per room

        Room::create($data);
        return redirect()->route('rooms.index')->with('success', 'Room created successfully');
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'room_name' => 'required',
            'rent_amount' => 'required|numeric',
            'utility_bill' => 'required|numeric',
            'active_yn' => 'required|in:Y,N',
        ]);

        $data = $request->all();
        $data['internet_bill'] = 0; // Ensure it's cleared if previously set

        $room->update($data);
        return redirect()->route('rooms.index')->with('success', 'Room updated successfully');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully');
    }
}
