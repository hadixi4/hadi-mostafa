<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\RentalRequest;
use Illuminate\Http\Request;

class RentalRequestController extends Controller
{
    // طلباتي، أو الطلبات الواصلة على عقاراتي
    public function index(Request $request)
    {
        $id = $request->user()->id;

        return RentalRequest::with('property')
            ->where('user_id', $id)
            ->orWhereHas('property', fn ($q) => $q->where('user_id', $id))
            ->get();
    }

    // الزبون بيبعت طلب إيجار
    public function store(Request $request, Property $property)
    {
        abort_unless($request->user()->role === 'customer', 403);
        abort_unless($property->status === 'available', 422, 'Property is not available');

        $rental = $property->rentalRequests()->firstOrCreate(
            ['user_id' => $request->user()->id, 'status' => 'pending']
        );

        return response()->json($rental, 201);
    }

    // صاحب العقار بيقبل أو بيرفض
    public function update(Request $request, RentalRequest $rentalRequest)
    {
        abort_unless($rentalRequest->property->user_id === $request->user()->id, 403);
        abort_unless($rentalRequest->status === 'pending', 422, 'Request already answered');
        $data = $request->validate(['status' => 'required|in:accepted,rejected']);

        if ($data['status'] === 'accepted') {
            abort_unless($rentalRequest->property->status === 'available', 422, 'Property is not available');
            $rentalRequest->property->update(['status' => 'under_rent']);
        }

        $rentalRequest->update($data);

        return $rentalRequest;
    }
}
