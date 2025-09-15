<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\EntryAndExitLog;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function reportEntryExit(Request $request)
    {
        $logs = EntryAndExitLog::with('ip_address,login')
            ->orderByDesc('created_at')
            ->paginate(15); // 15 رکورد در هر صفحه

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }
}
