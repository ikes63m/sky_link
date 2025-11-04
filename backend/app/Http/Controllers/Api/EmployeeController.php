<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::where('is_active', true)->orderBy('last_name')->get();
        return response()->json(['data' => $employees]);
    }
}
