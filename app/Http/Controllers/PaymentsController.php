<?php

namespace App\Http\Controllers;

use App\Models\Payments;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = Payments::all();
        return response()->json($payments);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id'=>'required|integer',
            'amount'=>'required|string',
            'payment_status'=>'required|string',
            
        ]);

        $payment = new Payments;
        $payment->order_id = $validated['order_id'];
        $payment->amount = $validated['amount'];
        $payment->payment_status = $validated['payment_status'];
       

        $payment->save();
        return response()->json(['message' => 'Payment created successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Payments $payments)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payments $payments)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payments $payments)
    {
        $validated = $request->validate([
            'order_id'=>'required|integer',
            'amount'=>'required|string',
            'payment_status'=>'required|string',
          
        ]);

        $payments->order_id = $validated['order_id'];
        $payments->amount = $validated['amount'];
        $payments->payment_status = $validated['payment_status'];
       

        $payments->save();
        return response()->json(['message' => 'Payment updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payments $payments)
    {
        //
    }
}
