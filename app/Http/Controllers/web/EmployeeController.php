<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Services\EmployeeService;

class EmployeeController extends Controller
 {
    public function __construct(protected EmployeeService $employeeService) {}
 }
