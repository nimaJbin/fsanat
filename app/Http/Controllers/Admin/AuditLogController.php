<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Queries\Admin\GetAuditLogs;
use Illuminate\Contracts\View\View;

class AuditLogController extends Controller
{
    public function index(GetAuditLogs $getAuditLogs): View
    {
        return view('admin.audit-logs.index', ['logs' => $getAuditLogs()]);
    }
}
