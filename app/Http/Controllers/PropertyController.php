<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::with('propertyType')->get();
        $types = PropertyType::all();
        return view('properties.index', compact('properties', 'types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_type_id' => 'required|exists:property_types,id',
            'property_code' => 'required|unique:properties,property_code',
            'address' => 'required'
        ]);

        Property::create($request->all());
        return redirect()->route('properties.index')->with('success', 'Property created successfully');
    }

    public function update(Request $request, Property $property)
    {
        $request->validate([
            'property_type_id' => 'required|exists:property_types,id',
            'property_code' => 'required|unique:properties,property_code,' . $property->id,
            'address' => 'required'
        ]);

        $property->update($request->all());
        return redirect()->route('properties.index')->with('success', 'Property updated successfully');
    }

    public function destroy(Property $property)
    {
        $property->delete();
        return redirect()->route('properties.index')->with('success', 'Property deleted successfully');
    }
}
