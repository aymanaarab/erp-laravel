<?php

namespace App\Http\Controllers;

use App\Services\ActivityLogService;

abstract class Controller
{
    protected function logActivity(string $action, string $tableName, int $recordId, ?array $oldValues = null, ?array $newValues = null): void
    {
        ActivityLogService::log($action, $tableName, $recordId, $oldValues, $newValues);
    }

    protected function respondWithSuccess(string $message, $data = null, int $code = 200)
    {
        if (request()->wantsJson() || request()->ajax()) {
            $response = ['success' => true, 'message' => $message];
            if ($data !== null) $response['data'] = $data;
            return response()->json($response, $code);
        }
        return redirect()->back()->with('success', $message);
    }

    protected function respondWithError(string $message, int $code = 400)
    {
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['success' => false, 'message' => $message], $code);
        }
        return redirect()->back()->with('error', $message);
    }
}
