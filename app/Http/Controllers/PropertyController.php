<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class PropertyController extends Controller
{
    //داله ترجع كل العقارات بل قاعده
    public function index()
    {
        $properties=Property::all();
        return $properties;
    }
    //داله بترجع عقار واحد حسب رقمه 
    public function show($id)
    {
        $property=Property::findorfail($id);
        return $property;
    }
    //داله بتسمح باضافه عقار
    public function store(Request $request)
    {
    $request->validate([
    'title'=>
    'required','string',
    'description'=>
    'required','string',
    'price'=>
    'required','numeric',
    'address'=>
    'required','string',
    'type'=>
    'required','in:house,shop,land',
    'status'=>
    'required','in:availabel,under_rent,sold'
    ]);
    //بحفظ بيانات المؤجر بقاعدخ البيانات
    $property = Property::create([
        'user_id' => auth()->id(),
        'title' => $request->title,
        'description' => $request->description,
        'price' => $request->price,
        'address' => $request->address,
        'type' => $request->type,
        'status' => $request->status,
    ]);

    return $property;
}
//تابع بيسمح بتعديل بيانات العقار 
public function update(Request $request, $id)
{
    $property = Property::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'address' => 'required|string',
        'type' => 'required|in:house,shop,land',
        'status' => 'required|in:available,under_rent,sold',
    ]);

    $property->update($request->all());

    return redirect()->back()
        ->with('success', 'Property updated successfully');
}
//داله حذف عقار 
public function destroy($id)
{
    $property = Property::findOrFail($id);

    $property->delete();

    return response()->json([
        'message' => 'Property deleted successfully'
    ]);
}
}


