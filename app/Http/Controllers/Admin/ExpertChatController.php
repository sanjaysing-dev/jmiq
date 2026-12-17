<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AskExpertUser;
use Illuminate\Http\Request;
use App\DataTables\ExpertChatDatatable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Toastr;

class ExpertChatController extends Controller
{
    /**
     * Show expert chat listing with DataTable
     */
    public function userList(ExpertChatDatatable $dataTable)
    {
        return $dataTable->render('backend.admin.expert-chat.index');
    }

    /**
     * Delete expert chat user/question
     */
    public function deleteUser($id)
    {
        if (config('app.demo_mode')) {
            return response()->json([
                'status'  => 'danger',
                'message' => __('this_function_is_disabled_in_demo_server'),
                'title'   => 'error',
            ]);
        }

        try {
            $module = AskExpertUser::findOrFail($id);
            $module->delete();

            Toastr::success(__('delete_successful'));
            return response()->json([
                'status'   => 'success',
                'message'  => __('delete_successful'),
                'title'    => __('success'),
                'redirect' => route('expert-chat'),
            ]);
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            Log::error('User Delete Error', [
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'status'  => 'danger',
                'message' => $e->getMessage(),
                'title'   => __('error'),
            ]);
        }
    }

    /**
     * Reply to expert chat user (send email + update status)
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string|max:2000',
        ]);

        try {
            $chat = AskExpertUser::findOrFail($id);

            // Mail details
            $mailData = [
                'from_name'  => auth()->user()->name,
                'from_email' => auth()->user()->email,
                'to_name'    => $chat->name,
                'to_email'   => $chat->email,
                'question'   => $chat->question,
                'reply'      => $request->reply,
            ];

            // Send email
            Mail::send('emails.expert-reply', $mailData, function ($message) use ($mailData) {
                $message->from($mailData['from_email'], $mailData['from_name']);
                $message->to($mailData['to_email'], $mailData['to_name']);
                $message->subject('Reply to your question');
            });

            // Update DB
            $chat->reply  = $request->reply;
            $chat->status = 'success';
            $chat->save();

            Toastr::success(__('Reply sent successfully.'));
            return redirect()->back();
        } catch (\Throwable $e) {
            storeSystemLog(
                $e->getMessage(),
                $e->getTraceAsString(),
                __METHOD__
            );
            Log::error('Reply Error', [
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}