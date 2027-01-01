<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    private array $rules = [
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'address' => 'required|string|max:255',
        'type' => 'required|in:house,shop,land',
        'status' => 'required|in:available,under_rent,sold',
    ];

    public function index()
    {
        return Property::with('images')->get();
    }

    public function show(Property $property)
    {
        return $property->load('images');
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'owner', 403);

        // العقار بينضاف باسم المستخدم المسجل دخول
        $property = $request->user()->properties()->create($request->validate($this->rules));

        return response()->json($property, 201);
    }

    public function update(Request $request, Property $property)
    {
        abort_unless($property->user_id === $request->user()->id, 403);
        $property->update($request->validate($this->rules));

        return $property;
    }

    public function destroy(Request $request, Property $property)
    {
        abort_unless($property->user_id === $request->user()->id, 403);
        $property->delete();

        return ['message' => 'Property deleted successfully'];
    }
}


