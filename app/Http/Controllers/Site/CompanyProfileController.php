<?php
namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\CompanyDetails;
use App\Models\Country;
use App\Models\JobApplication;
use App\Models\State;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CompanyProfileController extends Controller
{
    public function index()
    {

        if (Auth::user()->user_first_time == 1) {
            return redirect()->route('company.dashboard');
        }

        $user           = Auth::user();
        $countries      = Country::where('status', 1)->get();
        $states         = State::where('status', 1)->get();
        $city           = City::where('status', 1)->get();
        $companyDetails = CompanyDetails::where('user_id', $user->id)->first();

        return view('frontend.company.profile', compact('user', 'companyDetails', 'countries', 'states', 'city'));
    }

    public function store(Request $request)
    {

        $user = Auth::user();

        $validated = $request->validate([
            'company_name'        => 'required|string|max:255',
            'industry'            => 'required|string|max:255',
            'number_of_employees' => 'required|string|max:255',
            'designation'         => 'required|string|max:255',
            'address'             => 'required|string',
            'country_id'          => 'required|string',
            'state_id'            => 'required',
            'city_id'             => 'required',
            'postal_code'         => 'required|string|max:20',
        ], [
            'country_id.required' => 'Please select country',
            'state_id.required'   => 'Please select state',
            'city_id.required'    => 'Please select city',
        ]);

        try {

            $user->address         = $request->address;
            $user->address2        = $request->address2;
            $user->country_id      = $request->country_id;
            $user->state_id        = $request->state_id;
            $user->city_id         = $request->city_id;
            $user->postal_code     = $request->postal_code;
            $user->user_first_time = 1;
            $user->save();

            CompanyDetails::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'company_name'        => $request->company_name,
                    'industry'            => $request->industry,
                    'number_of_employees' => $request->number_of_employees,
                    'designation'         => $request->designation,

                ]
            );

            Toastr::success(__('Update successful'));

            return redirect()->route('company.dashboard');
        } catch (Exception $e) {
            Toastr::warning($e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function dashboard()
    {
        return redirect()->route('company.dashboard');
        $user    = auth()->user();
        $user_id = $user->id ;
        $company =  CompanyDetails::where('user_id', $user_id)->first();
        $applications = JobApplication::with(['user', 'job', 'interview'])->latest()->paginate(10);
        return view('frontend.company.dasboard', compact('applications','company', 'user'));
    }

    public function editProfile()
    {
        $user    = auth()->user();
        $user_id = $user->id ;
        $companyDetails =  CompanyDetails::where('user_id', $user_id)->first();
        $countries      = Country::where('status', 1)->get();
        $states         = State::where('status', 1)->get();
        $cities           = City::where('status', 1)->get();

        return view('frontend.company.edit-profile', compact('companyDetails', 'user', 'countries', 'states', 'cities'));
    }

    public function updateProfile(Request $request)
    {
              
        $request->validate([
            'first_name' => 'required|string|max:255',
            'phone'      => [
                                'required',
                                'numeric',
                                Rule::unique('users', 'phone')->ignore($request->user_id),
                            ],
            'address'               => 'required|string|max:500',
        ]);
        
        try {
            DB::beginTransaction();

            $user_id = $request->user_id; 
            $user = User::findOrFail($user_id);
            
            if ($user) { 
                $user->update([
                    'first_name'    => $request->first_name,
                    'last_name'   => $request->last_name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'address2' => $request->address2,
                ]);
            }

            DB::commit();

            Toastr::success(__('Your profile updated successfully.'));          

            return redirect()->route('company-edit-profile');

        } catch (\Exception $e) {
            DB::rollBack();

            Toastr::error(__('Unable to update!'));

            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }

    public function updateCompanyDetails(Request $request)
    {
    
        $request->validate([
            'company_name'          => 'required|string|max:255',
            'industry'              => 'required|string|max:255',
            'number_of_employees'   => 'required|string|min:1',
            'designation'           => 'required|string|max:255',
            'city_id'               => 'required',
            'state_id'              => 'required',
            'country_id'            => 'required',
            'postal_code'            => 'required',
        ]);

        try {
            DB::beginTransaction();
            $user_id = $request->user_id;
            $company =  CompanyDetails::where('user_id', $user_id)->first();
            
            $company->update([
                'industry'            => $request->industry,
                'number_of_employees' => $request->number_of_employees,
                'designation'         => $request->designation,
            ]);

            $user_id = $request->user_id; 
            $user = User::findOrFail($user_id);
            
            if ($user) { 
                $user->update([
                    'city_id'    => $request->city_id,
                    'state_id'   => $request->state_id,
                    'country_id' => $request->country_id,
                    'postal_code' => $request->postal_code,
                ]);
            }

            DB::commit();

            Toastr::success(__('Company details updated successfully.'));        

            return redirect()->route('company-edit-profile');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }

    public function userAppliedList()
{
    $companydata  = CompanyDetails::where('user_id', auth()->id())->first();
    $companyName  = $companydata->company_name;

    $applications = JobApplication::with(['user', 'job', 'interview'])
        ->whereHas('job', function ($query) use ($companyName) {
            $query->where('company_name', $companyName);
        })
        ->latest()
        ->paginate(10);

    // Get all recordings
    $files = collect(Storage::disk('public')->files('recordings'));

    // Add matched recordings to each application
    $applications->map(function ($application) use ($files) {
        $roomId = optional($application->interview)->room_id;

        if ($roomId) {
            $matchingFiles = $files->filter(function ($file) use ($roomId) {
                return Str::startsWith(basename($file), 'interview-' . $roomId . '_');
            });

            // Add to application object (dynamic property)
            $application->recordings = $matchingFiles->map(function ($file) {
                return [
                    'path' => $file,
                    'url' => Storage::url($file),
                    'name' => basename($file),
                ];
            });
        } else {
            $application->recordings = collect();
        }

        return $application;
    });

    return view('frontend.company.jobapplication', compact('applications'));
}

    public function downloadResume($id)
    {
        $application = JobApplication::findOrFail($id);

        if ($application->resume && Storage::disk('public')->exists($application->resume)) {
            $extension = pathinfo($application->resume, PATHINFO_EXTENSION);

            $userName = str_replace(' ', '-', strtolower($application->first_name));
            $userLastName = str_replace(' ', '-', strtolower($application->last_name));
            $dateTime     = now()->format('Y-m-d_H-i-s');
            $fileName = $userName . '_' . $userLastName . '_' . $dateTime . '.' . $extension;


            return Storage::disk('public')->download($application->resume, $fileName);            
        }

        return back()->with('error', __('Resume not found.'));
    }

    public function downloadPortfolio($id)
    {
        $application = JobApplication::findOrFail($id);

        if ($application->cover_letter && Storage::disk('public')->exists($application->cover_letter)) {
            $extension = pathinfo($application->cover_letter, PATHINFO_EXTENSION);

            $userName = str_replace(' ', '-', strtolower($application->first_name));
            $userLastName = str_replace(' ', '-', strtolower($application->last_name));
            $dateTime     = now()->format('Y-m-d_H-i-s');
            $fileName = $userName . '_' . $userLastName . '_' . $dateTime . '.' . $extension;

            return Storage::disk('public')->download($application->cover_letter, $fileName); 

        }

        return back()->with('error', __('Portfolio not found.'));
    }

}
