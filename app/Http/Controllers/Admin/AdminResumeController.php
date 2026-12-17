<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\DataTables\ResumeDataTable;
use App\Models\User;
use App\Models\Resume;
use App\Models\Country;
use App\Models\JobseekerProfile;
use App\Models\ProfileMeta;
use App\Traits\PaymentTrait;
use Barryvdh\DomPDF\Facade\Pdf;
use Brian2694\Toastr\Facades\Toastr;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;



class AdminResumeController extends Controller
{



    public function __construct()
    {

    }

    public function index(ResumeDataTable $dataTable){

        $resume = Resume::all();

        return $dataTable->render('backend.admin.resume.index');


    }

    public function create()
    {
        $jobseekerFields = Schema::getColumnListing((new JobseekerProfile())->getTable());
        $profileMetaFields = Schema::getColumnListing((new ProfileMeta())->getTable());

        $excludeJobseeker = ['id', 'user_id', 'full_name', 'email', 'dob', 'gender', 'mobile_number', 'alternate_contact', 'city', 'state', 'pincode', 'created_at', 'updated_at', 'languages_known','video_path','resumeid'];
        $excludeMeta      = ['id','user_id', 'created_at','job_type','joining_date','updated_at','resumeid'];

        $jobseekerFields   = array_diff($jobseekerFields, $excludeJobseeker);
        $profileMetaFields = array_diff($profileMetaFields, $excludeMeta);
        $availableAdditionalFields = ['achievements', 'soft-skills','talent-acquisition','graphic-design','uiux-design',  'video-introduction','cooking-skill','behance','you-tube' ,'reference', 'cover-letter' ,'quote', 'cover-letter-body' , 'new-education', 'letter-to','company-data' , 'spring-education', 'new-activities', 'new-languages','expertise-skill'];

        return view('backend.admin.resume.create', compact('jobseekerFields', 'profileMetaFields','availableAdditionalFields'));
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'name'    => 'required|string|max:255|unique:resume_templates,name',
            'type'    => 'nullable|string|max:50|unique:resume_templates,type',
            'image'   => 'required',
            'content' => 'required',
            'status'  => 'nullable|in:active,inactive',
        ], [
            'name.required'    => 'Name is required and must be unique',
            'type.required'    => 'Please select type and type will be unique',
            'content.required' => 'Content is required',
            'image.required'   => 'Image is required',
        ]);

    $validationRules = $request->input('validation', []);

    foreach ($validationRules as $field => $limits) {
        $min = $limits['min'] ?? null;
        $max = $limits['max'] ?? null;

        $rule = 'nullable|string';

        if ($min) {
            $rule .= '|min:' . (int)$min;
        }
        if ($max) {
            $rule .= '|max:' . (int)$max;
        }

        $rules[$field] = $rule;
    }

    $validated = $request->validate($rules);

        $postData = [
            'name'    => $request->input('name', ''),
            'type'    => $request->input('type', ''),
            'content' => $request->input('content', ''),
            'status'  => $request->input('status', 'inactive'),

            'necessary_jobseeker_profiles_fields' => $request->has('jobseeker_fields') 
                                                        ? json_encode($request->input('jobseeker_fields')) 
                                                        : null,
            'necessary_profile_meta_fields'       => $request->has('profilemeta_fields') 
                                                        ? json_encode($request->input('profilemeta_fields')) 
                                                        : null,
            'additional_fields'                   => $request->has('additional_fields') 
                                                        ? json_encode($request->input('additional_fields')) 
                                                        : null,
            'show_graph'                          => $request->input('show_graph', 'no'), // yes/no
            'latest_structure'                          => $request->input('latest_structure'), // yes/no
            'section_types' => $request->section_types ? $request->section_types : null,
           'validation_rules' => json_encode($validationRules),

        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('public/images'), $imageName);
            $postData['image'] = $imageName;
        }

        try {
            $saveResume = Resume::create($postData);

            Toastr::success("Resume created successfully.");
            return redirect()->route('resume.index')->with('success', 'Resume created successfully.');

        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );

            Toastr::warning(__($e->getMessage()));
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }


    public function toggleStatus(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required',
        ]);

        $post = $request->all();

        $updateArr  = array(
            'status'=>$post['status'] ?? ''
        );

        $update = Resume::where(['id'=>$post['id'] ])->update($updateArr);

        return response()->json(['status' => true, 'new_status' =>$post['status'] ]);
    }

    public function destroy(Request $request ,$id)
    {

        $resume = Resume::findOrFail($id);
        try{
        $resume->delete();
            Toastr::success("Resume deleted  successfully.");
            return back();

        }catch (\Throwable $e) {
            storeSystemLog(
                        $e->getMessage(),
                        $e->getTraceAsString(),
                        __METHOD__ 
            );

            Toastr::warning(__($e->getMessage()));
            return back();


        }
    }
    public function edit($id)
    {
        $resume = Resume::findOrFail($id);

        $jobseekerFields = Schema::getColumnListing((new JobseekerProfile())->getTable());
        $profileMetaFields = Schema::getColumnListing((new ProfileMeta())->getTable());

        $excludeJobseeker = ['id', 'user_id', 'full_name', 'email', 'dob', 'gender', 'mobile_number', 'alternate_contact', 'city', 'state', 'pincode', 'created_at', 'updated_at', 'languages_known','video_path','resumeid'];
        $excludeMeta      = ['id','user_id', 'job_type','joining_date','created_at', 'updated_at','resumeid'];

        $availableAdditionalFields = ['achievements', 'soft-skills','talent-acquisition','graphic-design','uiux-design', 'honors-awards',  'video-introduction', 'cooking-skill', 'behance','you-tube' ,'reference', 'cover-letter', 'quote', 'cover-letter-body' , 'new-education', 'company-data', 'letter-to', 'spring-education', 'new-activities', 'new-languages','expertise-skill'];
        $savedAdditionalFields = $resume->additional_fields 
                                ? json_decode($resume->additional_fields, true) ?? []
                                : [];
        $jobseekerFields   = array_diff($jobseekerFields, $excludeJobseeker);
        $profileMetaFields = array_diff($profileMetaFields, $excludeMeta);

        // Decode stored JSON into arrays
        $selectedJobseekerFields = $resume->necessary_jobseeker_profiles_fields 
            ? json_decode($resume->necessary_jobseeker_profiles_fields, true) 
            : [];
        $selectedProfileMetaFields = $resume->necessary_profile_meta_fields 
            ? json_decode($resume->necessary_profile_meta_fields, true) 
            : []; 
         $validationRules = $resume->validation_rules 
        ? json_decode($resume->validation_rules, true) 
        : [];

        return view('backend.admin.resume.edit', compact(
            'resume',
            'jobseekerFields',
            'profileMetaFields',
            'selectedJobseekerFields',
            'selectedProfileMetaFields',
            'availableAdditionalFields',
            'savedAdditionalFields',
            'validationRules'
        ));
    }


    public function update(Request $request, Resume $resume)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'type'   => 'nullable|string|max:50',
            'content'=> 'nullable',
            'status' => 'nullable|in:active,inactive',
            'show_graph' => 'nullable|in:yes,no',
            'latest_structure' => 'nullable|in:0,1',
            'section_types'=> 'nullable',
        ]);

        
        $validationRules = $request->input('validation', []); // comes from form inputs

    foreach ($validationRules as $field => $limits) {
        $fieldRule = 'nullable|string';

        if (!empty($limits['min'])) {
            $fieldRule .= '|min:' . (int) $limits['min'];
        }
        if (!empty($limits['max'])) {
            $fieldRule .= '|max:' . (int) $limits['max'];
        }

        $rules[$field] = $fieldRule;
    }

    // 3. Run validation
    $validated = $request->validate($rules);

        // Handle Image
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($resume->image && file_exists(public_path('public/images/' . $resume->image))) {
                unlink(public_path('public/images/' . $resume->image));
            }

            // Upload new image
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('public/images'), $imageName);

            $validated['image'] = $imageName;
        }

        // Handle checkboxes and additional fields
        $validated['necessary_jobseeker_profiles_fields'] = $request->has('jobseeker_fields')
            ? json_encode($request->jobseeker_fields)
            : null;

        $validated['necessary_profile_meta_fields'] = $request->has('profilemeta_fields')
            ? json_encode($request->profilemeta_fields)
            : null;

        $validated['additional_fields'] = $request->has('additional_fields')
            ? json_encode($request->additional_fields)
            : null;

        $validated['show_graph'] = $request->input('show_graph', 'no');
        $validated['latest_structure'] = $request->input('latest_structure', 0);
        $validated['name'] = $request->input('name', null);
        $validated['type'] = $request->input('type', null);
         $validated['section_types'] = $request->has('section_types')
            ? $request->section_types : null;

        $validated['validation_rules'] = !empty($validationRules) 
        ? json_encode($validationRules) 
        : null;
           
        try {
            $resume->update($validated);

            Toastr::success("Resume updated successfully.");
            return redirect()->route('resume.index')->with('success', 'Resume updated successfully.');

        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            Toastr::warning(__($e->getMessage()));

            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}