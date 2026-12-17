<?php
namespace App\Http\Controllers;

use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $user = User::firstOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name'              => $googleUser->getName(), // You don't have a 'name' column
                    'firebase_auth_id'  => $googleUser->getId(),
                    'password'          => bcrypt('dummy'),
                    'status '           => 1,
                    'role_id'           => 3,
                    'email_verified_at' => now(),
                ]
            );

            Auth::login($user);
            Toastr::success(__('Login successfully'));

            if (Auth::user()->user_first_time == 0) {
                return redirect()->route('first-time-registration');
            } else {
                 return redirect()->route('my-profile');
            }
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
        }
    }
}
