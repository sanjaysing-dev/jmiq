<?php

use App\Http\Controllers\Admin\AjaxController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobUserController;
use App\Http\Controllers\Resume\ResumeBuilderController;
use App\Http\Controllers\Resume\PublicResumeController;
use App\Http\Controllers\Resume\VideoController;
use App\Http\Controllers\Site\AuthController;
use App\Http\Controllers\Site\CartController;
use App\Http\Controllers\Site\CourseController;
use App\Http\Controllers\Site\ExamController;
use App\Http\Controllers\Site\FrontendController;
use App\Http\Controllers\Site\InstructorController;
use App\Http\Controllers\Site\MarkController;
use App\Http\Controllers\Site\PaymentController;
use App\Http\Controllers\Site\ProfileController;
use App\Http\Controllers\Site\ComingController;
use App\Http\Controllers\Site\StudentController;
use App\Http\Controllers\Site\StudentDashboardController;
use App\Http\Controllers\Site\PurchaseController;
use App\Http\Controllers\Site\RecordLectureController;
use App\Http\Controllers\Site\ReviewController;
use App\Http\Controllers\Site\UpcomingupdatesController;
use App\Http\Controllers\Student\OrganizationController;
use App\Http\Controllers\Student\TicketController;
use App\Http\Controllers\Student\WishlistController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\CareerProgramController;
use App\Http\Controllers\Site\CourseTabController;
use App\Http\Controllers\Site\ArchieveTabController;
use App\Http\Controllers\Site\CareerTabController;
use App\Http\Controllers\InterviewTestController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\Site\CompanyProfileController;
use App\Http\Controllers\Site\AskExpertController;
use App\Http\Controllers\JobSeekerNotificationController;
use App\Http\Controllers\Site\RecruitController;
use App\Http\Controllers\JobSeekerUserController;
use App\Http\Controllers\TestInvitationController;
use App\Http\Controllers\TestTakeController;
use App\Http\Controllers\AchieveStudentController;

Route::any('env-editor', function () {
    \Illuminate\Support\Facades\Log::info('env-editor', []);

    return redirect('/');
})->where('anything', '.*');
Route::any('env-editor/key', function () {
    \Illuminate\Support\Facades\Log::info('env-editor-key', []);
    return redirect('/');
})->where('anything', '.*');

Route::get('/question-answer', [ProfileController::class, 'qanswer'])->name('question-answer');
Route::post('/question-answer/subjects', [ProfileController::class, 'getSubjects'])->name('qa.subjects');
Route::post('/question-answer/questions', [ProfileController::class, 'getQuestions'])->name('qa.questions');
Route::get('/question-answer/{slug}', [ProfileController::class, 'show'])->name('question-answer.show');


Route::get('/applications/{id}/resume', [CompanyProfileController::class, 'downloadResume'])->name('download.resume');
Route::get('/applications/{id}/portfolio', [CompanyProfileController::class, 'downloadPortfolio'])->name('download.portfolio');

Route::post('/upload-recording', [InterviewTestController::class, 'recording'])->name('upload-recording');

Route::get('/user-interview', [InterviewTestController::class, 'userjobInterviewList'])->name('user-interview');

Route::get('/interview-test/{room}', [InterviewTestController::class, 'show']);
Route::post('/interview/schedule', [InterviewTestController::class, 'schedule'])->name('interview.schedule');
Route::post('/interview/telephonic-schedule', [InterviewTestController::class, 'telephonicShedule'])->name('telephonic-interview.schedule');
Route::post('/interview-test/{room}/ice', [InterviewTestController::class, 'sendIce']);
Route::get('/join-interview/{id}', [InterviewTestController::class, 'joinInterview'])->name('join-interview');
Route::post('/feedback/store', [InterviewTestController::class, 'storeFeedback'])->name('feedback.store');


Route::get('auth/google', [GoogleController::class, 'redirectToGoogle']);
Route::get('oauth/gmail/callback', [GoogleController::class, 'handleGoogleCallback']);


//Route::get('/resume/preview/{user_id}/{type?}', [PublicResumeController::class, 'preview'])
   // ->name('resume.public.preview');

Route::get('resume/preview/{user_id}/{type?}', [PublicResumeController::class, 'viewResume']);
Route::post('/submit-company-details', [PublicResumeController::class, 'companyDetails'])->name('submit-company-details');

Route::group(['prefix' => localeRoutePrefix()], function () {
    Route::get('/', [FrontendController::class, 'index'])->name('home');
    Route::get('/home2', [FrontendController::class, 'home2'])->name('home2');
    Route::get('/home3', [FrontendController::class, 'home3'])->name('home3');
    Route::match(['get', 'post'], 'app-setting', [HomeController::class, 'changeAppSetting'])->name('change.app.setting');

    Route::resource('all-jobs', JobUserController::class);
    Route::resource('all-jobs-list', JobSeekerUserController::class);
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::get('/jobs/{job}/apply', [JobUserController::class, 'create'])->name('jobs.apply.form');
        Route::post('/jobs/{job}/apply', [JobUserController::class, 'store'])->name('jobs.apply.submit');
        Route::post('/apply-job/{job}', [JobUserController::class, 'applyJob'])->name('jobs.direct.apply');
         Route::get('/job-application', [JobUserController::class, 'jobapplication'])->name('jobs.application');
         Route::post('/queries/store', [JobUserController::class, 'querystore'])->name('queries.store');
         Route::get('/queries/by-job/{job}', [JobUserController::class, 'byJob']);
         Route::post('/reschedule/store', [JobUserController::class, 'reschedulestore'])->name('reschedule.store');
        Route::post('/confirm/store', [JobUserController::class, 'confirmationstore'])->name('confirm.store');
         Route::post('/telreschedule/store', [JobUserController::class, 'telreschedulestore'])->name('telreschedule.store');

        Route::get('/interview-list', [JobUserController::class, 'jobapplication'])->name('interview-list');

    });

    Route::get('cache-clear', [HomeController::class, 'cacheClear'])->name('cache.clear');
    Route::get('seeder-seed', [HomeController::class, 'seeder'])->name('seeder-seed');

    /*--------------------=================================== Frontend route ===========================================*/

    /* Archive 360 Route  */
    Route::get('/marks', [MarkController::class, 'index'])->name('marks');
    Route::get('/marks/create', [MarkController::class, 'create'])->name('marks.create');
    Route::post('/marks/store', [MarkController::class, 'store'])->name('marks.store');
    Route::get('/marks/{mark}/edit', [MarkController::class, 'edit'])->name('marks.edit');
    Route::put('/marks/{mark}', [MarkController::class, 'update'])->name('marks.update');
    Route::delete('/marks/{mark}', [MarkController::class, 'destroy'])->name('marks.destroy');
    Route::get('/get-subjects/{classroom}', [MarkController::class, 'getSubjects']);
    Route::get('/graphic-report', [MarkController::class, 'graphicReport'])->name('graphic-report');
    Route::get('user-module', [MarkController::class, 'tabindex'])->name('user.module.tab');

    Route::get('/graphic-report-card', [MarkController::class, 'newReport'])->name('graphic-report-card');
    Route::get('/digital-report-card', [MarkController::class, 'digitalReport'])->name('digital-report-card');
    Route::get('/digital-report-card-final', [MarkController::class, 'digitalFinalReport'])->name('digital-report-card-final');



    Route::get('/prerecord-lecture', [RecordLectureController::class, 'recoredLectures'])->name('prerecord-lecture');
    Route::get('/prerecord-lecture/{course}', [RecordLectureController::class, 'show'])->name('prerecord-lecture-cource');
    Route::get('/module/buy', [RecordLectureController::class, 'buy'])->name('module.buy');
    Route::get('/lecture/watch/{id}', [RecordLectureController::class, 'watch'])->name('lecture.watch')->middleware('auth');
    Route::post('/razorpay/payment-success', [RecordLectureController::class, 'paymentSuccess'])->name('razorpay.payment.success');

    Route::get('/language-tranning', [RecordLectureController::class, 'languageTranning'])->name('language-tranning');
    Route::get('/tranning/watch/{id}', [RecordLectureController::class, 'showTranning'])->name('tranning.watch')->middleware('auth');
    Route::post('/training/{id}/message', [RecordLectureController::class, 'sendMessage'])->name('training.message.send');
     Route::post('/training/{id}/message/career', [CareerProgramController::class, 'sendMessage'])->name('training.message.send.career');
    Route::post('/training/participant/respond-invite', [RecordLectureController::class, 'respondInvite'])
        ->name('training.participant.inviteRespond');
         Route::post('/training/participant/respond-invite/career', [CareerProgramController::class, 'respondInvite'])
        ->name('training.participant.inviteRespond.career');
    Route::get('/training/check-invite', [RecordLectureController::class, 'checkInvitation'])->name('training.checkInvitation');
     Route::get('/training/check-invite/career', [CareerProgramController::class, 'checkInvitation'])->name('training.checkInvitation.career');
   Route::get('/expert-guidance/{user}', [RecordLectureController::class, 'showGuide'])
    ->name('expert.guidance.engine');
  Route::get('/subscriptions', [RecordLectureController::class, 'moduleList'])->name('subscriptions.list');
  Route::get('/subscribe/{id}', [RecordLectureController::class, 'buy'])->name('subscription.subscribe');
// Add participant to a training
    Route::post('/training/{id}/add-participant', [RecordLectureController::class, 'addParticipant'])->name('training.participant.add');
    Route::post('/training/{id}/add-participant/career', [CareerProgramController::class, 'addParticipant'])->name('training.participant.add.career');

    /*===================authentication route=============*/
    Route::group(['prefix' => 'student', 'as' => 'student.'], function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('sign-up', [AuthController::class, 'signUp'])->name('sign_up');
    });
    Route::get('activation/{email}/{code}', [AuthController::class, 'activation']);
    Route::get('password-forgot', [AuthController::class, 'forgotPassword'])->name('password.forgot');
    Route::post('password-forgot', [AuthController::class, 'forgot'])->name('forgot.password-email');
    Route::get('confirm-otp/{email}/{otp}', [AuthController::class, 'confirmOtp']);
    Route::get('confirm-password-otp', [AuthController::class, 'passwordOtpSubmit'])->name('confirm.password.otp-submit');
    Route::post('confirm.password-update', [AuthController::class, 'passwordUpdate'])->name('confirm.password-update');
    /*===================authentication route=============*/

    /*===================instructor route=============*/
    Route::group(['prefix' => 'instructors'], function () {
        Route::get('/', [InstructorController::class, 'instructor'])->name('instructors');
        Route::get('/signUp', [AuthController::class, 'signUp'])->name('instructor.sign_up');
        Route::post('/contact', [InstructorController::class, 'instructorContact'])->name('instructor.contact');
        Route::get('/register', [AuthController::class, 'signUp'])->name('instructor.register');
        Route::post('follow', [InstructorController::class, 'follow'])->name('follow');
    });
    Route::get('instructors/{slug}', [InstructorController::class, 'instructorDetails'])->name('instructor.details');
    Route::get('instructor-courses', [InstructorController::class, 'loadCourses'])->name('instructor.courses');
    Route::get('instructor-books', [InstructorController::class, 'loadBooks'])->name('instructor.books');
    Route::get('instructor-blogs', [InstructorController::class, 'loadBlogs'])->name('instructor.blogs');

    Route::post('socialLogin', [AuthController::class, 'socialLogin'])->name('social.login');
    // email verified all user
    Route::get('/email-verified', [ProfileController::class, 'email_verified'])->name('email-verified');
    Route::get('/email-verify', [ProfileController::class, 'email_otp_verify'])->name('email-otp-verify');
    Route::get('/email-already-verify', [ProfileController::class, 'email_already_verify'])->name('email-already-verify');
    // first time user registration
    Route::get('/first-time-registration', [ProfileController::class, 'first_time_registration'])->name('first-time-registration');
    Route::get('/school-student-form', [ProfileController::class, 'school_student_form'])->name('school-student-form');
    Route::get('/college-student-form', [ProfileController::class, 'college_student_form'])->name('college-student-form');
    Route::get('/jobseeker-form', [ProfileController::class, 'college_student_form'])->name('jobseeker-form');
    Route::post('/first-time-registration/update', [ProfileController::class, 'first_time_registration_update'])->name('first-time-registration-update');
    Route::post('/school-student-form/store', [ProfileController::class, 'school_student_form_store'])->name('school-student-form-store');
    Route::post('/college-student-form/store', [ProfileController::class, 'college_student_form_store'])->name('college-student-form-store');
    Route::post('/user-profile/update', [ProfileController::class, 'updateEditProfile'])->name('user-profile.update');
    Route::post('/student-profile/update', [ProfileController::class, 'studentupdateEditProfile'])->name('student-profile.update');

    Route::group(['middleware' => 'studentCheck'], function () {
        Route::match(['get', 'post'], 'checkout', [PurchaseController::class, 'checkout'])->name('checkout');
        Route::get('user/invoice/{trx_id}', [PurchaseController::class, 'invoice'])->name('user.invoice');
        Route::match(['get', 'post'], 'user/complete-order', [PurchaseController::class, 'completeOrder'])->name('complete.order');
        Route::get('user/download-invoice/{trx_id}', [PurchaseController::class, 'downloadInvoice'])->name('download.invoice');
        Route::get('free-course', [PurchaseController::class, 'completeOrder'])->name('free.course');
        Route::post('onesignal/update-subscription', [ProfileController::class, 'oneSignalSubscribe'])->name('onesignal.update-subscription');

        //payment redirection
        Route::post('paypal-redirect', [PaymentController::class, 'paypalRedirect'])->name('paypal.redirect');
        Route::get('stripe/redirect', [PaymentController::class, 'stripeRedirect'])->name('stripe.redirect');
        Route::get('mollie/redirect', [PaymentController::class, 'mollieRedirect'])->name('mollie.redirect');
        Route::get('skrill/redirect', [PaymentController::class, 'skrillRedirect'])->name('skrill.redirect');
        Route::match(['post', 'get'], 'sslcommerze/redirect', [PaymentController::class, 'sslRedirect'])->name('sslcommerze.redirect');
        Route::get('bkash/redirect', [PaymentController::class, 'bkashRedirect'])->name('bkash.redirect');
        Route::get('bkash/execute', [PaymentController::class, 'bkashExecute']);
        Route::get('nagad/redirect', [PaymentController::class, 'nagadRedirect'])->name('nagad.redirect');
        Route::get('nagad/callback', [PaymentController::class, 'nagadVerify'])->name('nagad.callback');
        Route::get('aamarpay/redirect', [PaymentController::class, 'aamarpayRedirect'])->name('aamarpay.redirect');
        Route::get('paytm/redirect', [PaymentController::class, 'paytmRedirect'])->name('paytm.redirect');
        Route::post('paytm/success', [PaymentController::class, 'payTmSuccess'])->name('payTm.success');
        Route::get('razorpay/redirect', [PaymentController::class, 'razorpayRedirect'])->name('razorpay.redirect');
        Route::get('flutter-wave/redirect', [PaymentController::class, 'fwRedirect'])->name('fw.redirect');
        //google pay
        Route::get('mercadopago/redirect', [PaymentController::class, 'mercadoPagoRedirect'])->name('mercadoPago.redirect');
        //jazzcash
        Route::get('midtrans/redirect', [PaymentController::class, 'midtransRedirect'])->name('midtrans.redirect');
        Route::get('telr/redirect', [PaymentController::class, 'telrRedirect'])->name('telr.redirect');
        Route::get('iyzico/redirect', [PaymentController::class, 'iyzicoRedirect'])->name('iyzico.redirect');
        Route::get('iyzico/retrieve', [PaymentController::class, 'retrieveIyzico'])->name('iyzico.callback');
        Route::get('hitpay/redirect', [PaymentController::class, 'hitpayRedirect'])->name('hitpay.redirect');
        Route::get('uddokta-pay/redirect', [PaymentController::class, 'uddoktaPyRedirect'])->name('uddokta.pay.redirect');
        Route::POST('process/pg-data', [PaymentController::class, 'pgProcess'])->name('process.pg');

        // routes/web.php
      Route::post('subscription/checkout', [PaymentController::class, 'subscriptionCheckout'])->name('subscription.checkout');
    Route::get('/subscription/checkout', [PaymentController::class, 'subscriptionSuccess'])
    ->name('subscription.checkout.success');
   
        /*============== Resume routes ===========================*/

        Route::get('resume-template', [ResumeBuilderController::class, 'index'])->name('resume-template');
        Route::get('resume-view/{type}', [ResumeBuilderController::class, 'viewResume'])->name('resume-view');
         Route::get('resume-download/{type}', [ResumeBuilderController::class, 'downloadResume'])->name('resume-download');
         Route::get('preview-resume/{type}', [ResumeBuilderController::class, 'previewStaticResume'])->name('preview-resume');
         Route::get('edit-resume/{type}', [ResumeBuilderController::class, 'editResume'])->name('edit-resume');
         Route::post('update-resume', [ResumeBuilderController::class, 'updateResume'])->name('update-resume');
         Route::post('add-student-profile', [ResumeBuilderController::class, 'addStudentProfile'])->name('add-student-profile');
           Route::post('add-student-profile-withform', [ResumeBuilderController::class, 'addStudentProfilewithform'])->name('add-student-profile-withform');

          Route::get('d2', [ResumeBuilderController::class, 'downloadResume2']);

            Route::post('resume/upload', [ResumeBuilderController::class, 'resumeparseupload'])->name('resume-upload');

        Route::middleware(['auth'])->group(function () {
    Route::get('/intro-video', [VideoController::class, 'show'])->name('intro.video');
    Route::post('/upload-video', [VideoController::class, 'upload'])->name('upload.video');
    Route::delete('/delete-video', [VideoController::class, 'delete'])->name('delete.video');

  

    Route::get('/resume/download/{username}/{type?}', [PublicResumeController::class, 'download'])
    ->name('resume.public.download');

    });

    Route::get('/php-info', function () {
        phpinfo();
    });
        /*============== End ===========================*/

        /*============== Profile login ===========================*/
        Route::get('dashboard', [ProfileController::class, 'myProfile'])->name('my-profile');
        Route::get('my-profile', [ProfileController::class, 'myProfile']);
        Route::get('all-course-info', [ProfileController::class, 'allCourseInfo'])->name('all-course-info');
        Route::get('edit-profile', [ProfileController::class, 'editProfile'])->name('edit.profile');
        Route::post('profile-update', [ProfileController::class, 'updateProfile'])->name('profile-update');
        Route::get('upcoming-lecture', [ProfileController::class, 'ulecture'])->name('upcoming-lecture');
        Route::get('upcoming-lecture/{id}', [ProfileController::class, 'selectedCourse'])->name('selected-course');
        Route::get('subscribe-lecture/{id}', [ProfileController::class, 'lectureSubscribe'])->name('lecture.subscribe');
        Route::post('upcoming-lecture/payment-Success', [ProfileController::class, 'paymentSuccess'])->name('lecture.paymentSuccess');
        Route::get('assigned-test/{id?}', [ProfileController::class, 'atest'])->name('assigned-test');
        Route::get('company-quiz', [ProfileController::class, 'companyQuiz'])->name('company-quiz');
        // Route::get('tests/start/{test}', [ProfileController::class, 'starttest'])->name('test.start');
        Route::post('/test/{test}/submit', [ProfileController::class, 'submitTest'])->name('test.submit');
        Route::post('/test/save-answer', [ProfileController::class, 'saveAnswer'])->name('test.saveAnswer');
        Route::get('/server-time', [ProfileController::class, 'now'])->name('server.time');
        Route::get('test-result/{test}', [ProfileController::class, 'showResult'])->name('test.result');
        Route::get('quiz-result/{test}', [ProfileController::class, 'showQuizResult'])->name('quiz.result');

        /* =====student dashboard====== */
         Route::get('student-support', [StudentDashboardController::class, 'support'])->name('student-support');
         Route::post('submit-query', [StudentDashboardController::class, 'submit_query'])->name('submit-query');
         
         Route::get('student-dashboard', [StudentController::class, 'student_dashboard'])->name('student.dashboard');
         Route::get('upcoming-classes', [StudentController::class, 'upcoming_classes'])->name('student.upcoming-classes');
         Route::get('subscribed-classes', [StudentController::class, 'subscribed_classes'])->name('student.subscribed-classes');
         Route::get('upcoming-classes/{id}', [StudentController::class, 'class_details'])->name('student.class-details');
         Route::get('subscribe-class/{id}', [StudentController::class, 'classesSubscribe'])->name('class.subscribe');
         Route::post('/class/payment-success', [StudentController::class, 'classPaymentSuccess'])
    ->name('class.paymentSuccess');
         Route::get('live-tution-classes/{id}', [StudentController::class, 'liveTutionClass'])->name('live-tution-classes');

         Route::prefix('student-notifications')->middleware(['auth'])->group(function () {
            Route::get('/', [StudentController::class, 'studentNotifications'])->name('student.notifications');
            Route::post('/', [StudentController::class, 'notifications_store'])->name('student.notifications.store');
            Route::post('/{id}/status/{status}', [StudentController::class, 'notifications_changeStatus'])->name('student.notifications.changeStatus');
            Route::delete('/{id}', [StudentController::class, 'notifications_destroy'])->name('student.notifications.destroy');
            Route::post('/mark-all-read', [StudentController::class, 'notifications_markAllRead'])->name('student.notifications.markAllRead');
            Route::post('/mark-all-unread', [StudentController::class, 'notifications_markAllUnRead'])->name('student.notifications.markAllUnRead');
            Route::post('/delete-all', [StudentController::class, 'notifications_deleteAll'])->name('student.notifications.deleteAll');
        });

         Route::get('/server-all-time', [ProfileController::class, 'servertimenow'])->name('server.time.all');

        Route::get('test/{testId}/section/{sectionId}/start', [ProfileController::class, 'starttest'])
        ->name('test.startsection');
        Route::get('quiz/{testId}/section/{sectionId}/start', [ProfileController::class, 'startquiz'])
     ->name('quiz.startsection');

// Submit section answers
Route::post('test/{testId}/section/{sectionId}/submit', [ProfileController::class, 'submitSection'])
    ->name('test.section.submit');

    Route::post('quiz/{quizId}/section/{sectionId}/submit', [ProfileController::class, 'submitQuizSection'])
    ->name('quiz.section.submit');

// Break screen before next section
Route::get('test/{testId}/section/{nextSectionId}/break', [ProfileController::class, 'breakScreen'])
    ->name('test.section.break');

Route::get('quiz/{quizId}/section/{nextSectionId}/break', [ProfileController::class, 'breakQuizzScreen'])
    ->name('quiz.section.break');

        Route::post('apply-coupon', [CartController::class, 'applyCoupon'])->name('apply.coupon');
        Route::get('delete-apply-coupon/{id}', [CartController::class, 'deleteAppliedCoupon'])->name('delete.applied.coupon');

        Route::group(['as' => 'course.'], function () {
            Route::get('purchase-courses', [ProfileController::class, 'purchaseCourses'])->name('purchase');
            Route::get('recently-viewed-courses', [ProfileController::class, 'recentlyViewedCourses'])->name('recently-viewed');
            Route::get('wishlist-courses', [WishlistController::class, 'wishlists'])->name('wishlist');
            Route::get('my-certificate', [ProfileController::class, 'certificate'])->name('certificate');
            Route::get('certificate/{id}', [ProfileController::class, 'certificateShow'])->name('certificate-show');
            Route::get('certificate-download/{id}', [ProfileController::class, 'certificateDownload'])->name('certificate-download');
        });
        Route::post('add-remove-wishlist', [WishlistController::class, 'addOrRemoveWishlist'])->name('add.remove.wishlist');

        Route::group(['as' => 'book.'], function () {
            Route::get('purchase-book', [ProfileController::class, 'purchaseBook'])->name('purchase');
            Route::get('recently-viewed-book', [ProfileController::class, 'recentlyViewedBook'])->name('recently-viewed');
            Route::get('wishlist-book', [ProfileController::class, 'wishlistBook'])->name('wishlist');
        });
        Route::get('notification', [ProfileController::class, 'notification'])->name('notification');
        Route::post('notification', [ProfileController::class, 'notificationUpdate'])->name('notification.update');
        Route::post('delete', [ProfileController::class, 'notificationDelete'])->name('notification.delete');
        Route::get('setting', [ProfileController::class, 'profileSetting'])->name('setting');
        Route::post('setting-status-change', [ProfileController::class, 'systemStatus'])->name('setting.status.change');
        Route::post('user/account', [ProfileController::class, 'accountDelete']);
        Route::get('change-password', [AuthController::class, 'changePassword'])->name('change.password');
        Route::post('change-password', [AuthController::class, 'changePasswordUpdate'])->name('change.password-update');
        Route::get('wallet', [ProfileController::class, 'wallet'])->name('wallet');
        Route::match(['get', 'post'], 'user/recharge-wallet', [ProfileController::class, 'walletRecharge'])->name('recharge.wallet');
        Route::get('meetings', [ProfileController::class, 'meeting'])->name('meetings');
        Route::get('my-assignment', [ProfileController::class, 'myAssignment'])->name('my-assignment');
        Route::get('assignment-details/{slug}]', [ProfileController::class, 'assignmentDetails'])->name('assignment.details');
        Route::post('assignment-submit', [ProfileController::class, 'assignmentSubmit'])->name('assignment.submit');
        Route::post('assignment-submit-delete', [ProfileController::class, 'submittedAssignmentDelete'])->name('assignment.submit.delete');
        /*============== Profile login ===========================*/

        Route::get('my-course/{slug}', [CourseController::class, 'myCourse'])->name('my-course');
        Route::get('my-quiz/{slug}', [CourseController::class, 'myQuiz'])->name('my-quiz');
        Route::post('my-answer', [CourseController::class, 'quizAnswerSubmit'])->name('quiz-answer');
        Route::post('save-progress', [CourseController::class, 'saveProgress'])->name('save-progress');
        Route::get('course/{course}/lesson/{slug}', [CourseController::class, 'lessonDetails'])->name('lesson.details');
        Route::get('course/resource', [CourseController::class, 'courseResource'])->name('resource.details');
        Route::get('answers/{slug}', [CourseController::class, 'showQuizAnswer'])->name('quiz-answer.show');
        Route::post('course-refund', [PurchaseController::class, 'refund'])->name('course.refund');
        Route::get('support', [TicketController::class, 'support'])->name('help.support');
        Route::resource('support-tickets', TicketController::class);
        Route::post('support-tickets-reply', [TicketController::class, 'reply'])->name('support-tickets.reply');
        Route::get('download-resource/{id}', [ProfileController::class, 'resourceDownload'])->name('download.resource');
    });

    Route::post('subscribe', [FrontendController::class, 'subscribe'])->name('subscribe');
    /* ==========jobseeker notification ============== */
    Route::prefix('jobseeker-notifications')->middleware(['auth'])->group(function () {
        Route::get('/', [JobSeekerNotificationController::class, 'index'])->name('jobseeker.notifications.index');
        Route::post('/', [JobSeekerNotificationController::class, 'store'])->name('jobseeker.notifications.store');
        Route::post('/{id}/status/{status}', [JobSeekerNotificationController::class, 'changeStatus'])->name('jobseeker.notifications.changeStatus');
        Route::delete('/{id}', [JobSeekerNotificationController::class, 'destroy'])->name('jobseeker.notifications.destroy');
        Route::post('/mark-all-read', [JobSeekerNotificationController::class, 'markAllRead'])->name('jobseeker.notifications.markAllRead');
        Route::post('/mark-all-unread', [JobSeekerNotificationController::class, 'markAllUnRead'])->name('jobseeker.notifications.markAllUnRead');
        Route::post('/delete-all', [JobSeekerNotificationController::class, 'deleteAll'])->name('jobseeker.notifications.deleteAll');
    });

    /*===================== Course Route ==============================*/

    Route::get('courses', [CourseController::class, 'course'])->name('courses');
    Route::get('category/{slug}', [CourseController::class, 'categoryCourses'])->name('category.courses');
    Route::get('load-category', [CourseController::class, 'loadCategory'])->name('load.category');
    Route::get('load.levels', [CourseController::class, 'loadLevel'])->name('load.levels');
    Route::get('course/{slug}', [CourseController::class, 'courseDetails'])->name('course.details');
    Route::get('course-getdetails/{slug}', [CourseController::class, 'courseDetailsforslug'])->name('course.getdetails');
    Route::post('store-comment', [ReviewController::class, 'storeComment'])->name('store.comment');
    Route::get('load-more-reviews', [ReviewController::class, 'reviews'])->name('load.reviews');
    Route::get('load-subject', [CourseController::class, 'loadSubject'])->name('load.subject');

    Route::post('header-search', [FrontendController::class, 'headerSearch'])->name('header.search');

    Route::get('organizations/{slug}', [OrganizationController::class, 'details'])->name('organization.details');
    Route::get('organization-load-instructor', [OrganizationController::class, 'loadInstructor'])->name('organization.instructor');
    Route::get('organization-load-course', [OrganizationController::class, 'loadCourse'])->name('organization.course');
    Route::resource('upcoming-updates', UpcomingupdatesController::class);
    Route::get('course-lecture-data/{id}', [UpcomingupdatesController::class, 'upcomingDatashow'])->name('course-lecture-data');
    Route::get('/download/{filename}', [UpcomingupdatesController::class, 'download'])->name('download.file');
     /* ROUTE FOR COURSE TAB*/
    Route::get('user-course/{slug}', [CourseTabController::class, 'index'])->name('user.course.tab');
    /* END */ 
    /* ROUTE FOR archieve-360 TAB*/
    Route::get('archieve-360', [ArchieveTabController::class, 'index'])->name('user.archieve-360.tab');
    /* END */ 
    /* ROUTE FOR archieve-360 TAB*/
    Route::get('career-360', [CareerTabController::class, 'index'])->name('user.career-360.tab');
    /* END */
    /*ROUTE FOR UPDATING BADGES*/ 
    Route::post('course-tab/update_badge', [CourseTabController::class, 'updateBadges'])->name('coure-tab.update.badge');
    /*END*/ 
    
    /* career program */
    Route::get('skill-development/{catid?}', [CareerProgramController::class, 'skillDevelopment'])->name('career.skill');
    Route::get('skill-development-details/{slug}', [CareerProgramController::class, 'courseDetails'])->name('skill.details');
    Route::post('skill-query', [CareerProgramController::class, 'submit_query'])->name('skill.query');

    Route::get('career-language-training', [CareerProgramController::class, 'languageTraining'])->name('career.language-training');
    Route::get('career-language-training/{slug}', [CareerProgramController::class, 'moduleDetails'])->name('career.details');
    
    /* db seed route */
    Route::get('/seed-skill-category', function () {
        Artisan::call('db:seed', [
            '--class' => 'SkillCategorySeeder',
            '--force' => true,
        ]);

        return 'Seeder run successfully!';
    });

    
    Route::get('system-log-testing', [CareerProgramController::class, 'systemLogTesting'])->name('systemLogTesting');


    /*===================== blog Route ==============================*/

    Route::get('blog', [BlogController::class, 'showAllBlog'])->name('blog');
    Route::get('blog/feature', [BlogController::class, 'showAllBlogFeature'])->name('blog.feature');
    Route::post('filter-blogs', [BlogController::class, 'filterBlog'])->name('filter.blog');
    Route::get('blog/{slug}', [BlogController::class, 'blogDetails'])->name('blog-details');
    Route::get('comingsoon', [ComingController::class, 'comingSoon'])->name('comingsoon');

    Route::group(['middleware' => 'auth'], function () {
        Route::post('blog-comment', [BlogController::class, 'comment'])->name('blog.comment');
        Route::get('blog-comments/{id}', [BlogController::class, 'comments'])->name('blog.comments');
        Route::post('comment-reply', [BlogController::class, 'reply'])->name('blog.comment.reply');
        Route::get('comment-replies', [BlogController::class, 'replies'])->name('blog.comment.replies');
    });

    //web setting change
    Route::post('update-website-setting', [FrontendController::class, 'UpdateWebsiteSetting'])->name('update.website-setting');

    Route::get('about-us', [FrontendController::class, 'about_us'])->name('front.about-us');
    Route::get('business-policies', [FrontendController::class, 'business_policies'])->name('front.business-policies');
    Route::get('services-detailn', [FrontendController::class, 'services_detailn'])->name('front.services-detailn');
    Route::get('contact-us', [FrontendController::class, 'contact_us'])->name('front.contact-us');
    Route::post('contact-us', [FrontendController::class, 'submitContactForm'])->name('front.submit-contact-form');
    Route::get('privacy-policy', [FrontendController::class, 'privacy_policy'])->name('front.privacy-policy');
    Route::get('cancellation-and-refund-policy', [FrontendController::class, 'cancellation_and_refund_policy'])->name('front.cancellation-and-refund-policy');
    Route::get('terms-and-conditions', [FrontendController::class, 'terms_and_conditions'])->name('front.terms-and-conditions');
    Route::get('book', function () {
        return view('frontend.book');
    })->name('book');

    Route::get('book-category', function () {
        return view('frontend.book_category');
    })->name('book.category');

    Route::get('book-details', function () {
        return view('frontend.book_details');
    })->name('book.details');

    //add to cart route
    Route::post('add-to-cart', [CartController::class, 'addToCart'])->name('add.cart');
    Route::get('item/remove', [CartController::class, 'itemRemove']);
    Route::get('cart-view', [CartController::class, 'cartView'])->name('cart.view');

    //dynamic page route
    Route::get('page/{link}', [FrontendController::class, 'page']);

    //will be deleted soon
    Route::get('welcome', function () {
        return view('frontend.welcome');
    });

    Route::get('upcoming-exams-list', [ExamController::class, 'examAllData'])->name('upcoming-exams-list');

    Route::get('exam-details/{slug}', [ExamController::class, 'examDetails'])->name('exam.details');

    //for ajax request
    Route::prefix('ajaxs')->as('ajaxs.')->group(function () {
        Route::get('states-by-country/', [AjaxController::class, 'getStates'])->name('states-by-country');
        Route::get('cities-by-state', [AjaxController::class, 'getCities'])->name('cities-by-state');

    });

    //company profile
    Route::get('company-first-time-registration', [CompanyProfileController::class, 'index'])->name('company-first-time-registration');
    Route::post('company-profile-save', [CompanyProfileController::class, 'store'])->name('mycompanyProfilesave');
    
    Route::get('company-dashboard', [CompanyProfileController::class, 'dashboard'])->name('company-dashboard');
    Route::get('company-edit-profile', [CompanyProfileController::class, 'editProfile'])->name('company-edit-profile1');
    Route::post('company-update-profile', [CompanyProfileController::class, 'updateProfile'])->name('company-update-profile1');
    Route::post('company-update-details', [CompanyProfileController::class, 'updateCompanyDetails'])->name('company-update-details1');
    Route::get('job-apply-list', [CompanyProfileController::class, 'userAppliedList'])->name('job-apply-list');

    //ask for expert
    Route::get('/ask-expert/jobseeker', [AskExpertController::class, 'jobseeker'])->name('ask-expert.jobseeker');
Route::get('/ask-expert/student', [AskExpertController::class, 'student'])->name('ask-expert.student');

Route::post('/ask-expert/start-chat', [AskExpertController::class, 'startChat'])->name('ask-expert.start-chat');
Route::post('/ask-expert/chat', [AskExpertController::class, 'chat'])->name('ask-expert.chat');
//recruit

Route::get('/recruit', [RecruitController::class, 'index'])->name('recruit.home');
Route::get('/create-test', [RecruitController::class, 'createTest'])->name('create-test');
Route::get('/all-test', [RecruitController::class, 'allTest'])->name('all-test');
Route::get('/add-problems', [RecruitController::class, 'addProblems'])->name('add-problems');

});
Route::get('/test/{test}/invitation', [TestInvitationController::class, 'show'])->name('invitation.show');
Route::get('/test/{test}/take', [TestTakeController::class, 'take'])->name('test.take');

Route::get('/test/{test}/system-check', [TestTakeController::class, 'systemcheck'])->name('systemcheck');
Route::get('/test/{test}/instruction', [TestTakeController::class, 'instruction'])->name('instruction');

Route::get('/test/{test}/start-assessment', [TestTakeController::class, 'startassessment'])->name('start-assessment');

Route::get('/test/{testId}/question/{questionId}/questionNum/{questionNum}', [TestTakeController::class, 'question'])->name('question');
Route::get(
    '/test/{testId}/question/{questionId}/number/{questionNum}',
    [TestTakeController::class, 'question']
)->name('question');


Route::post('/save-answer', [TestTakeController::class, 'saveAnswer'])->name('answer');
Route::post('/test/{testId}/submittest', [TestTakeController::class, 'autoSubmit'])->name('test.autoSubmit');

Route::get('/test/help', [TestTakeController::class, 'help'])->name('help');
Route::get('/test/{test}/testdone', [TestTakeController::class, 'testdone'])->name('test.done');

Route::post('/test/{test}/store', [TestTakeController::class, 'store'])->name('test.store');

Route::get('/achieve-student/form', [AchieveStudentController::class, 'showForm'])->name('achieve.student.form');
Route::post('/achieve-student/store', [AchieveStudentController::class, 'store'])->name('achieve.student.store');

Route::get('/achieve-student/history', [AchieveStudentController::class, 'history'])
    ->name('achieve.student.history')
    ->middleware('auth');

Route::get('/achieve-student/view/{month_year}', [AchieveStudentController::class, 'viewMonth'])
    ->name('achieve.student.view')
    ->middleware('auth');

 Route::get('expert-advice', [ComingController::class, 'expertadvice'])->name('expert-advice');
 Route::get('mathematical-ability', [ComingController::class, 'mathematicalability'])->name('mathematical-ability');
 Route::get('language-mastery', [ComingController::class, 'languagemastery'])->name('language-mastery');
 Route::get('problem-solving-ability', [ComingController::class, 'problemsolvingability'])->name('problem-solving-ability');
 Route::get('iqlevel', [ComingController::class, 'iqLevel'])->name('iqlevel');
 Route::get('future-ready', [ComingController::class, 'futureReady'])->name('future-ready');
 Route::get('global-rank', [ComingController::class, 'globalRank'])->name('global-rank');
 Route::get('monthly-test', [ComingController::class, 'monthlyTest'])->name('monthly-test');
 Route::get('/monthly-test/select', [ComingController::class, 'selectMonthBeforeTest'])->name('monthly-test.select');

 Route::get('/student/tests/start/{student}/{test}/{monthYear}', [ComingController::class, 'start'])->name('frontend.tests.start');
Route::post('/student/tests/submit/{student}/{test}', [ComingController::class, 'submit'])->name('frontend.tests.submit');

Route::prefix('achieve/test')->middleware('auth')->name('test.results.')->group(function () {
    Route::get('/history', [ComingController::class, 'index'])->name('history');
    Route::get('/view/{month_year}', [ComingController::class, 'view'])->name('view');
});
 
require __DIR__ . '/auth.php';
