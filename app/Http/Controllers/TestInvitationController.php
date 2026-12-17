<?php

namespace App\Http\Controllers;

use App\Models\TestInvitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;

class TestInvitationController extends Controller
{
    public function show(Request $request, $testId)
    {

       try{
        $token = $request->query('token');
        // 1. find invitation
        $invitation = TestInvitation::where('test_id', $testId)
            ->where('token', $token)
            ->first();
        
        if (! $invitation) { 
          
            echo "<p><strong>Oops! This assessment link isnt active anymore.</strong></p>
                    <p>You might need a new invitation — please check with your recruiter or admin</p>"; 
            abort(404, 'Invalid invitation link.');
        }

        $invitedEmail = $invitation->email;
      
        // 2. If already logged in
        if (Auth::check()) {
            if (Auth::user()->email === $invitedEmail) {
                // correct user -> go to test page
                return redirect()->route('test.take', [$testId]);
            }
        }

        // 3. Not logged in
       session()->put('my_redirect_url', url()->full());

        $userExists = User::where('email', $invitedEmail)->exists();

        if ($userExists) {
            // redirect to login (prefill email)
            return redirect()->route('login')->with('prefill_email', $invitedEmail);
        } else {
            // redirect to register (prefill email)
            return redirect()->route('login')->with('prefill_email', $invitedEmail);
        }
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            DB::rollBack();
        }
    }
}