<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Queries\Admin\GetReports;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request, GetReports $getReports): View
    {
        abort_unless($request->user()?->isStaff(), 403);

        return view('admin.reports.index', ['report' => $getReports()]);
    }
}
