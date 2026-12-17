<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\DataTables\ResumeShareCompanyDetailsDataTable;
use App\Models\ResumeShareCompanyDetail;
use Illuminate\Http\Request;

class ResumeShareCompanyDetailController extends Controller
{

    public function details(ResumeShareCompanyDetailsDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.resume-share-details.index');
    }
    
    public function destroy($id)
    {
        $detail = ResumeShareCompanyDetail::findOrFail($id);
        $detail->delete();

        return response()->json([
                'success' => __('Details deleted successfully'),
                'route'   => route('resume-share-details'),
        ]);
    }
}
