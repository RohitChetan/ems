<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;   // 👈 ye line add karo
use Illuminate\Support\Facades\Log;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Sabhi employees ko latest ke order me fetch karo
        $employees = Employee::orderBy('id', 'desc')->paginate(10); // pagination ke sath

        // employees/index.blade.php view ko return karo
        return view('employees.index', compact('employees'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $r)
    {
        try {
            $data = $r->validate([
                'emp_code'   => 'required|unique:employees,emp_code',
                'name'       => 'required',
                'email'      => 'nullable|email|unique:employees,email',
                'phone'      => 'nullable',
                'department' => 'nullable',
                'position'   => 'nullable',
                'join_date'  => 'nullable|date',
                'photo'      => 'nullable|image|max:20448',
            ]);

            // handle photo upload
            if ($r->hasFile('photo')) {
                $path = $r->file('photo')->store('employees', 'public');
                $data['photo_path'] = 'storage/' . $path;
            }

            // remove "photo" from array (kyunki DB me column "photo_path" hai)
            unset($data['photo']);

            // save to DB
            \App\Models\Employee::create($data);

            \Log::info('Employee added successfully', $data);

            return redirect()->route('employees.index')->with('success', 'Employee added');
        } catch (\Exception $e) {
            \Log::error('Employee save failed: ' . $e->getMessage());
            return back()->withErrors('Failed to save employee. Check logs.');
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
