<?php

use App\Http\Controllers\Company\JobPostController;
use App\Http\Controllers\Company\CompanyProfileController;
use App\Http\Controllers\Company\CompanyTestController;
use App\Http\Controllers\Company\CompanyDoTestController;
use App\Http\Controllers\Company\ManageCategoryController;
use App\Http\Controllers\Company\ManageSubCategoryController;
use App\Http\Controllers\Company\TechnologyController;
use App\Http\Controllers\Company\ManageQuestionController;
use App\Http\Controllers\Company\ManageQuestionOptionController;
use App\Http\Controllers\Company\CompanyQuizQuestionController;
use App\Http\Controllers\Company\CompanyQuizInvitationController;
use Illuminate\Support\Facades\Route;


Route::group(['prefix' => localeRoutePrefix().'/company'], function () {
    
        Route::resource('jobs',JobPostController::class);
        Route::get('/job-applications', [JobPostController::class, 'userAppliedList'])->name('job-applications');
        Route::get('/copany/applications/{id}/resume', [JobPostController::class, 'downloadResume'])->name('download.resume');
        Route::get('/copany/applications/{id}/portfolio', [JobPostController::class, 'downloadPortfolio'])->name('download.portfolio');

        Route::get('/queries/{job_id}/{user_id}', [JobPostController::class, 'show'])->name('queries.show');
        Route::post('/queries/reply', [JobPostController::class, 'reply'])->name('queries.reply');

        Route::put('/reschedule/update', [JobPostController::class, 'rescheduleupdate'])->name('reschedule.update');
         Route::put('/telreschedule/update', [JobPostController::class, 'telrescheduleupdate'])->name('telreschedule.update');

        Route::get('/company-feedback-interview/{id}', [JobPostController::class, 'feedbackinterview'])->name('company-feedback-interview');
        
        Route::post('/resume/change-status', [JobPostController::class, 'changeStatus'])->name('resume.change-status');
        Route::post('/resume/comments', [JobPostController::class, 'comments'])->name('comments');
        Route::get('/resume/view/{id}', [JobPostController::class, 'viewResume'])->name('view.resume');

        
        Route::get('/dashboard', [JobPostController::class, 'dashboard'])->name('dashboard');

        Route::get('/edit-profile', [CompanyProfileController::class, 'editProfile'])->name('edit-profile');
        Route::post('/update-profile', [CompanyProfileController::class, 'updateProfile'])->name('update-profile');
        Route::post('/update-details', [CompanyProfileController::class, 'updateCompanyDetails'])->name('update-details');

        Route::resource('quiz', CompanyTestController::class);

        Route::get('/quiz-section/{quiz_id}', [CompanyTestController::class, 'sectionIndex'])->name('quiz-section');
        Route::get('/quiz-section/create/{quiz_id}', [CompanyTestController::class, 'sectioncreate'])->name('quiz-section.create');
        Route::post('/quiz-section/store/{quiz_id}', [CompanyTestController::class, 'sectionstore'])->name('quiz-section.store');
        Route::get('/quiz-section/edit/{section_id}', [CompanyTestController::class, 'sectionedit'])->name('quiz-section.edit');
        Route::put('/quiz-section/update/{section_id}', [CompanyTestController::class, 'sectionupdate'])->name('quiz-section.update');
        Route::post('/quiz-section/delete/{section_id}', [CompanyTestController::class, 'deletesection'])->name('quiz-section.delete');

        Route::get('/question/{section_id}', [CompanyQuizQuestionController::class, 'index'])->name('question.index');
        Route::get('/question/create/{question}', [CompanyQuizQuestionController::class, 'create'])->name('question.create');
        Route::post('/question/{question}', [CompanyQuizQuestionController::class, 'store'])->name('question.store');
        Route::get('/question/{id}/edit', [CompanyQuizQuestionController::class, 'edit'])->name('question.edit');
        Route::put('/question/{question}', [CompanyQuizQuestionController::class, 'update'])->name('question.update');
        Route::delete('/question/{question}', [CompanyQuizQuestionController::class, 'destroy'])->name('question.destroy');
        
        Route::get('/invitation', [CompanyQuizInvitationController::class, 'invitation'])->name('invitation');
        Route::get('/invitation/create', [CompanyQuizInvitationController::class, 'create'])->name('invitation.create');
        Route::post('/invitation/store', [CompanyQuizInvitationController::class, 'store'])->name('invitation.store');
        Route::get('/invitation/cancel/{invitation_id}', [CompanyQuizInvitationController::class, 'cancelInvitation'])->name('invitation.cancel');
        Route::delete('/invitation/delete/{invitation_id}', [CompanyQuizInvitationController::class, 'destroy'])->name('invitation.delete');
       Route::get('/dotest', [App\Http\Controllers\Company\CompanyDoTestController::class, 'index'])->name('dotest.index');
       Route::get('/dotest/all', [App\Http\Controllers\Company\CompanyDoTestController::class, 'all'])->name('dotest.all');
        
       Route::get('/candidate/{inv}/test/{test_id}', [JobPostController::class, 'downloadScore'])->name('download-score');
      
       Route::post('/dotest/{id}/update', [App\Http\Controllers\Company\CompanyDoTestController::class, 'update'])->name('dotest.update');
       Route::post('/dotest/{id}/clone', [App\Http\Controllers\Company\CompanyDoTestController::class, 'clone'])
     ->name('dotest.clone');
       Route::post('/tests/{id}/archive', [App\Http\Controllers\Company\CompanyDoTestController::class, 'archive'])
     ->name('dotest.archive');

     Route::post('/tests/unarchive', [App\Http\Controllers\Company\CompanyDoTestController::class, 'unarchive'])
          ->name('dotest.unarchive');

       Route::post('/tests/{id}/cancel', [App\Http\Controllers\Company\CompanyDoTestController::class, 'cancel'])
     ->name('dotest.cancel');
     Route::get('/dotest/{test}/invite', [App\Http\Controllers\Company\CompanyDoTestController::class,'invite'])
    ->name('dotest.invite');
    Route::post('/dotest/{test}/storeInvitation', [App\Http\Controllers\Company\CompanyDoTestController::class, 'storeInvitation'])
    ->name('dotest.storeInvitation');

       Route::post('/dotest/store', [App\Http\Controllers\Company\CompanyDoTestController::class, 'store'])->name('dotest.store');

       Route::get('/dotest/{id}/problems', [App\Http\Controllers\Company\CompanyDoTestController::class, 'problems'])->name('dotest.problems');
       // Show Problems page for a Test
      Route::get('/dotest/{test_id}/section/{section_id}/add-problem', [App\Http\Controllers\Company\CompanyDoTestController::class, 'addProblem'])->name('dotest.addProblem');
     Route::post('/dotest/{id}/add-sections', [App\Http\Controllers\Company\CompanyDoTestController::class, 'addSection'])
    ->name('dotest.addSection');
    
     Route::get('/dotest/section/{section_id}', [App\Http\Controllers\Company\CompanyDoTestController::class, 'getSectionDataById'])->name('dotest.getSectionDataById');

    Route::post('/dotest/sections/update_section', [App\Http\Controllers\Company\CompanyDoTestController::class, 'updateSectionById'])
    ->name('dotest.update_section');

    
      // AJAX attach
      Route::post('/dotest/{id}/questions/attach', [App\Http\Controllers\Company\CompanyDoTestController::class, 'attachQuestion'])
          ->name('dotest.question.attach');

      // AJAX detach (optional)
      Route::post('/dotest/{id}/questions/detach', [App\Http\Controllers\Company\CompanyDoTestController::class, 'detachQuestion'])
          ->name('dotest.question.detach');
     Route::post('/dotest/{test}/section/{section}/add-question/{question}', [App\Http\Controllers\Company\CompanyDoTestController::class, 'addQuestion'])
    ->name('company.dotest.add-question');
    // web.php
     Route::get('/dotest/{id}/questions/search', [App\Http\Controllers\Company\CompanyDoTestController::class, 'searchQuestions'])
    ->name('dotest.questions.search');
    Route::get('/dotest/{testId}/questions/filter', [CompanyDoTestController::class, 'filterQuestions'])->name('dotest.filterQuestions');

    Route::post('/tests/{id}/schedulesave', [App\Http\Controllers\Company\CompanyDoTestController::class, 'schedulesave'])
     ->name('dotest.schedulesave');

     Route::get('/dotest/candidate/answers/{id}', [App\Http\Controllers\Company\CompanyDoTestController::class, 'answers'])
     ->name('dotest.answers');
     Route::post('/dotest/candidate/submit-marks', [App\Http\Controllers\Company\CompanyDoTestController::class, 'submitMarks'])
     ->name('dotest.submitMarks');
     
     Route::post('/dotest/upload-csv', [App\Http\Controllers\Company\CompanyDoTestController::class, 'uploadCSV'])
     ->name('dotest.upload-csv');

      Route::post('/send-reminders', [App\Http\Controllers\Company\CompanyDoTestController::class, 'sendReminders'])->name('send.reminders');
      Route::post('/resend-invitation', [App\Http\Controllers\Company\CompanyDoTestController::class, 'resendInvitation'])->name('resend.invitation');
      Route::post('delete-invitations', [App\Http\Controllers\Company\CompanyDoTestController::class, 'deleteInvitations'])->name('delete.invitations');
       Route::post('extend-duration', [App\Http\Controllers\Company\CompanyDoTestController::class, 'extendDuration'])->name('extend.duration');

        Route::post('/dotest/ai-generate-questions', [CompanyDoTestController::class, 'generateAIQuestion'])->name('dotest.ai.generate');
        Route::post('/dotest/ai-save-questions', [CompanyDoTestController::class, 'saveAIQuestions'])
        ->name('dotest.ai.save');


       // create new question by company
      Route::resource('manage-categories', ManageCategoryController::class);
      Route::resource('manage-sub-categories', ManageSubCategoryController::class);
      Route::resource('manage-questions', ManageQuestionController::class);
      Route::resource('manage-question-options', ManageQuestionOptionController::class);
      Route::resource('technologies', TechnologyController::class);


});