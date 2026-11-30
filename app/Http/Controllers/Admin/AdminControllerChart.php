<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class AdminControllerChart extends Controller
{
    public function index(): View
    {
        return view('admin.chart');
    }
}
