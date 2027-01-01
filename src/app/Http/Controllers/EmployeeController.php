<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index() {
    return view('employees.index');
}

    public function byId(){
        $employees = Employee::orderBy('emp_id', 'asc')->get();

        return view('employees.index', compact('employees'));
        }

    public function byLastName(){
        $employees = Employee::orderBy('emp_lastname', 'asc')->orderBy('emp_firstname', 'asc')->get();
    
        return view('employees.index', compact('employees'));
        }


}
