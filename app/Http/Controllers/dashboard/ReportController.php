<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\EntryAndExitLog;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function reportEntryExit(Request $request)
    {
        $logs = EntryAndExitLog::with('user') // اینجا نام رابطه است
            ->orderByDesc('created_at')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }
}
