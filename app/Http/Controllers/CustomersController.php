<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customers;

class CustomersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customers::all(); 
        return view ('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'name' => 'required|min:3|max:64',
            'address' => 'required',
            'province' => 'required',
            'city' => 'required',
            'phone' => 'required',
            'email' => 'required',
        ], [
            'name.required' => 'Name harus diisi',
            'name.min' => 'Name minimal 3 karakter',
            'name.max' => 'Name maksimal 64 karakter',
            'address.required' => 'Address harus diisi',
            'email.required' => 'Email harus diisi',

        ]);

        $customers = customers::create($request->all());
        return redirect()->route('customers.index');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $customers = Customers::find($id); 
        return view ('customers.show', compact('customers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
