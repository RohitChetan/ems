<?php

namespace App\Http\Controllers;

use App\Models\ProxyAssignment;
use App\Models\Employee;
use Illuminate\Http\Request;

class ProxyAssignmentController extends Controller
{
    // Show all proxy assignments
    public function index()
    {
        $proxies = ProxyAssignment::with(['employee', 'proxyEmployee'])->get();
        return view('proxy_assignments.index', compact('proxies'));
    }

    // Show create form
    public function create()
    {
        $employees = Employee::all();
        return view('proxy_assignments.create', compact('employees'));
    }

    // Store new proxy assignment
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'proxy_employee_id' => 'required|exists:employees,id|different:employee_id',
            'effective_date' => 'required|date',
            'expires_at' => 'nullable|date|after_or_equal:effective_date',
        ]);

        ProxyAssignment::create($request->all());

        return redirect()->route('proxy_assignments.index')->with('success', 'Proxy assigned successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $proxy = ProxyAssignment::findOrFail($id);
        $employees = Employee::all();
        return view('proxy_assignments.edit', compact('proxy', 'employees'));
    }

    // Update proxy assignment
    public function update(Request $request, $id)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'proxy_employee_id' => 'required|exists:employees,id|different:employee_id',
            'effective_date' => 'required|date',
            'expires_at' => 'nullable|date|after_or_equal:effective_date',
        ]);

        $proxy = ProxyAssignment::findOrFail($id);
        $proxy->update($request->all());

        return redirect()->route('proxy_assignments.index')->with('success', 'Proxy updated successfully.');
    }

    // Delete proxy assignment
    public function destroy($id)
    {
        $proxy = ProxyAssignment::findOrFail($id);
        $proxy->delete();

        return redirect()->route('proxy_assignments.index')->with('success', 'Proxy deleted successfully.');
    }
}
