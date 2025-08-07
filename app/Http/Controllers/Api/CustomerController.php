<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Get all customers
    public function index()
    {
        return response()->json(Customer::all(), 200);
    }

    // Create new customer
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:150',
            'phone' => 'required|string|max:50'
        ]);

        // Check if already exists
        $exists = Customer::where('name', $request->name)
                    ->orWhere('phone', $request->phone)
                    ->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => 'Customer already exists'
            ], 409);
        }

        $customer = Customer::create($validated);
        return response()->json([
            'status'  => true,
            'message' => 'Customer created successfully',
            'data'    => $customer
        ], 201);
    }

    // Get single customer by ID
    public function show($id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }
        return response()->json($customer, 200);
    }

    // Update customer
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:150',
            'phone' => 'required|string|max:50'
        ]);

        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        // Check if same name/phone exists for other records
        $exists = Customer::where(function ($query) use ($request) {
                        $query->where('name', $request->name)
                              ->orWhere('phone', $request->phone);
                    })
                    ->where('customer_id', '!=', $id)
                    ->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => 'Customer already exists'
            ], 409);
        }

        $customer->update($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Customer updated successfully',
            'data'    => $customer
        ], 200);
    }

    // Delete customer
    public function destroy($id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        $customer->delete();
        return response()->json(['message' => 'Customer deleted successfully'], 200);
    }
}
