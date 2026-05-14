<?php

namespace App\Http\Controllers;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request){
        $query=Medicine::query();

        //Search function
        if($request->filled('search')){
            $query->where('medicine_name', 'like', '%' . $request->search . '%')
                  ->orWhere('generic_name', 'like', '%' . $request->search . '%')
                  ->orWhere('category', 'like', '%' . $request->search . '%');
        }

        //Filter function
        if($request->filled('category')){
            $query->where('category', $request->category);
        }

        if($request->filled('status')){
            $query->where('status', $request->status);
        }

        if($request->filled('expiration_date')){
            $query->whereDate('expiration_date', $request->expiration_date);
        }

        $medicines=$query->latest()->get();
        $categories = Medicine::select('category')->distinct()->pluck('category');
        $statuses = Medicine::select('status')->distinct()->pluck('status');
        $expiry = Medicine::select('expiration_date')->distinct()->pluck('expiration_date');
        return view('medicines.index', compact('medicines', 'categories', 'statuses', 'expiry'));
    }

    public function create(){
        
        return view('medicines.create');
    }

    public function show(Medicine $medicine){
        return view('medicines.show', compact('medicine'));
    }

    public function store(Request $request){
        $request->validate([
            'medicine_name' => 'required',
            'generic_name' => 'required',
            'category'=> 'required',
            'quantity' => 'required|integer|min:1',
            'expiration_date' => 'required',
            'price' => 'required|numeric',
            'status' => 'required|in:Available,Unavailable',
        ]);

        Medicine::create(request()->only([
            'medicine_name',
            'generic_name',
            'category',
            'quantity',
            'expiration_date',
            'price',
            'status',
        ]));

        return redirect()->route('medicines.index')->with('success', 'Added');
    }

    public function edit(Medicine $medicine){
        return view('medicines.edit', compact('medicine'));
    }

    public function update(Request $request, Medicine $medicine){
        $request->validate([
            'medicine_name' => 'required',
            'generic_name' => 'required',
            'category'=> 'required',
            'quantity' => 'required|integer|min:1',
            'expiration_date' => 'required',
            'price' => 'required|numeric',
            'status' => 'required|in:Available,Unavailable',
        ]);

        $medicine->update($request->only([
            'medicine_name',
            'generic_name',
            'category',
            'quantity',
            'expiration_date',
            'price',
            'status',
        ]));

        return redirect()->route('medicines.index')->with('success', 'Updated!');
    }

    public function destroy(Medicine $medicine){
        $medicine->delete();
        return redirect()->route('medicines.index')->with('success', 'Deleted');
    }
}
