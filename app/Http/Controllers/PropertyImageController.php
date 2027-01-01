<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyImageController extends Controller
{
    public function store(Request $request, Property $property)
    {
        abort_unless($property->user_id === $request->user()->id, 403);
        $request->validate(['image' => 'required|image|max:2048']);

        $path = $request->file('image')->store('properties', 'public');

        return response()->json($property->images()->create(['image' => $path]), 201);
    }

    public function destroy(Request $request, PropertyImage $image)
    {
        abort_unless($image->property->user_id === $request->user()->id, 403);
        Storage::disk('public')->delete($image->image);
        $image->delete();

        return ['message' => 'Image deleted'];
    }
}