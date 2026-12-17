<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\CompanyDetails;
use App\Models\Country;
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
    public function editProfile()
    {
        $user    = auth()->user();
        $user_id = $user->id ;
        $companyDetails =  CompanyDetails::where('user_id', $user_id)->first();
        $countries      = Country::where('status', 1)->get();
        $states         = State::where('status', 1)->get();
        $cities           = City::where('status', 1)->get();

        return view('backend.company.edit-profile', compact('companyDetails', 'user', 'countries', 'states', 'cities'));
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

            return redirect()->route('company.dashboard');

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

            return redirect()->route('company.dashboard');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }
}
