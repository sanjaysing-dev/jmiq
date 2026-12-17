<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemLog;
use App\DataTables\SystemLogDataTable;
use Illuminate\Http\Request;
use Toastr;


class SystemLogController extends Controller
{
    public function index(SystemLogDataTable $dataTable){
        
        return $dataTable->render('backend.admin.system_logs.index');
    }

    public function destroy($id)
    {
        if (config('app.demo_mode')) {
            return response()->json([
                'status'  => 'danger',
                'message' => __('this_function_is_disabled_in_demo_server'),
                'title'   => 'error',
            ]);
        }

        try {
            $SystemLog = SystemLog::findOrFail($id);


            $SystemLog->delete();

            Toastr::success(__('delete_successful'));
            return response()->json([
                'status'   => 'success',
                'message'  => __('delete_successful'),
                'title'    => __('success'),
                'redirect' => route('admin.system-log'),
            ]);
        } catch (\Throwable $e) {
            storeSystemLog(
                    $e->getMessage(),
                    $e->getTraceAsString(),
                    __METHOD__ 
            );
            Log::error('System Log Delete Error', [
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'status'  => 'danger',
                'message' => $e->getMessage(),
                'title'   => __('error'),
            ]);
        }
    }

    public function getErrorMessage($id)
    {
        $log = SystemLog::findOrFail($id);
        return response()->json([
            'message' => $log->error_message,
        ]);
    }

    public function getTrace($id)
    {
        $log = SystemLog::findOrFail($id);
        return response()->json([
            'trace' => $log->trace,
        ]);
    }

}
