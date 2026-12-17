<header class="navbar-dark-v1">
    <div class="header-position">
        <span class="sidebar-toggler">
            <i class="las la-times"></i>
        </span>
        <div class="dashboard-logo d-flex justify-content-center align-items-center py-20">
            <a class="logo" href="{{ route('admin.dashboard') }}">
                <img
                    src="{{ asset('public/logo.png') }}"
                    alt="Logo" height="30">
            </a>
            <a class="logo-icon" href="{{ route('admin.dashboard') }}">
                <img
                    src="{{ setting('admin_mini_logo') && @is_file_exists(setting('admin_mini_logo')['image_140x30']) ? get_media(setting('admin_mini_logo')['image_140x30']) : get_media('images/default/logo/logo-green-mini.png') }}"
                    alt="Logo" height="30">
            </a>
        </div>
        <nav class="side-nav">
            <ul>
                @if(hasPermission('admin.dashboard'))
                    <li class="{{ menuActivation(['admin/dashboard', 'admin'], 'active') }}">
                        <a href="{{ route('admin.dashboard') }}" role="button" aria-expanded="false"
                           aria-controls="dashboard">
                            <i class="las la-tachometer-alt"></i>
                            <span>{{ __('dashboard') }}</span>
                        </a>
                    </li>
                @endif
                @if(hasPermission('admin.enrollments'))
                    <li class="{{ menuActivation(['admin/enrollments'], 'active') }}">
                        <a href="{{ route('admin.enrollments') }}" role="button" aria-expanded="false"
                           aria-controls="dashboard">
                            <i class="las la-book-open"></i>
                            <span>{{ __('enrollments') }}</span>
                        </a>
                    </li>
                @endif



                @if(hasPermission('test.index') || hasPermission('test.create') || hasPermission('test.index'))
                    <li class="{{ menuActivation(['admin/test', 'admin/test/*', 'admin/test/create', 'admin/test', 'admin/test-report', 'admin/test/*'], 'active') }}">
                        <a href="#quemanagement" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['admin/test', 'admin/test/*', 'admin/test/create','admin/test-report', 'admin/test', 'admin/test/*'], 'true', 'false') }}"
                           aria-controls="quemanagement">
                            <i class="las la-user-tie"></i>
                            <span>{{ __('Test Management') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/test', 'admin/test/*', 'admin/test/create', 'admin/test', 'admin/test-report', 'admin/test/*'], 'show') }}"
                            id="quemanagement">

                            @if(hasPermission('test.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/test','admin/test/create', 'admin/test/*'], 'active') }}"
                                       href="{{ route('test.index') }}">{{ __('Test List') }}</a>
                                </li>
                                <li>
                                    <a class="{{ menuActivation(['admin/test-report'], 'active') }}"
                                       href="{{ route('test-report') }}">{{ __('Test Report') }}</a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif



                @if(hasPermission('category-test.index') || hasPermission('category-test.create') || hasPermission('category-test.index'))
                    <li class="{{ menuActivation(['admin/category-test', 'admin/category-test/*', 'admin/category-test/create', 'admin/category-test', 'admin/category-test/*'], 'active') }}">
                        <a href="#cquemanagement" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['admin/category-test', 'admin/category-test/*', 'admin/category-test/create', 'admin/category-test', 'admin/category-test/*'], 'true', 'false') }}"
                           aria-controls="quemanagement">
                            <i class="las la-user-tie"></i>
                            <span>{{ __('Category Test Management') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/category-test', 'admin/category-test/*', 'admin/category-test/create', 'admin/category-test', 'admin/category-test/*'], 'show') }}"
                            id="cquemanagement">

                            @if(hasPermission('category-test.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/category-test','admin/category-test/create', 'admin/category-test/*'], 'active') }}"
                                       href="{{ route('category-test.index') }}">{{ __('Test List') }}</a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif
                
                <!-- test management -->
                 @if(hasPermission('manage-test.index') || hasPermission('manage-test.create') || hasPermission('manage-test.update'))
                    <li class="{{ menuActivation(['admin/manage-test', 'admin/manage-test/*', 'admin/manage-test/create', 'admin/manage-test', 'admin/manage-test/*' , 'admin/manage-test-category','admin/manage-test-category/create', 'admin/manage-test-category/*'], 'active') }}">
                        <a href="#testmanagement" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['admin/manage-test', 'admin/manage-test/*', 'admin/manage-test/create', 'admin/manage-test', 'admin/manage-test/*'], 'true', 'false') }}"
                           aria-controls="testmanagement">
                            <i class="las la-user-tie"></i>
                            <span>{{ __('Do Test') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/manage-test', 'admin/manage-test/*', 'admin/manage-test/create', 'admin/manage-test', 'admin/manage-test/*', 'admin/manage-test-category','admin/manage-test-category/create', 'admin/manage-test-category/*'], 'show') }}"
                            id="testmanagement">
                            <li>
                                <a class="{{ menuActivation(['admin/manage-test','admin/manage-test/create', 'admin/manage-test/*'], 'active') }}" href="{{ route('manage-test.index') }}">                          
                                    <span>{{ __('Manage Test') }}</span>
                                </a>
                            </li>
                            <li>
                                <a class="{{ menuActivation(['admin/manage-test-category','admin/manage-test-category/create', 'admin/manage-test-category/*'], 'active') }}" href="{{ route('manage-test-category.index') }}">                       
                                    <span>{{ __('Manage Test Category') }}</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif


                 <!-- test question management -->
                 @if(hasPermission('manage_categories_create.index') || hasPermission('manage_categories_create.create'))
                     <li>
                        <a class="{{ menuActivation(['admin/company','admin/company/create', 'admin/company/*'], 'active') }}" href="{{ route('manage-categories.index') }}">
                            <i class="las la-user-tie"></i>                            
                            <span>{{ __('Do Test Question Bank') }}</span>
                        </a>
                    </li>
                @endif
                
                @if(hasPermission('qandanswer.index') || hasPermission('qandanswer.create') || hasPermission('qandanswer.index'))
                    <li class="{{ menuActivation(['admin/qandanswer', 'admin/qandanswer/*', 'admin/qandanswer/create', 'admin/qandanswer', 'admin/qandanswer/*','admin/topic/*'], 'active') }}">
                        <a href="#qandansweranagement" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['admin/qandanswer', 'admin/qandanswer/*', 'admin/qandanswer/create', 'admin/qandanswer', 'admin/qandanswer/*','admin/topic/*'], 'true', 'false') }}"
                           aria-controls="qandansweranagement">
                            <i class="las la-user-tie"></i>
                            <span>{{ __('Q&A Management') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/qandanswer', 'admin/qandanswer/*', 'admin/qandanswer/create', 'admin/qandanswer', 'admin/qandanswer/*','admin/topic/*'], 'show') }}"
                            id="qandansweranagement">

                            @if(hasPermission('qandanswer.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/qandanswer','admin/qandanswer/create', 'admin/qandanswer/*'], 'active') }}"
                                       href="{{ route('qandanswer.index') }}">{{ __('Q&A List') }}</a>
                                </li>
                            @endif

                               @if(hasPermission('topic.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/topic','admin/topic/create', 'admin/topic/*'], 'active') }}"
                                       href="{{ route('topic.index') }}">{{ __('Topics List') }}</a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif

                @if(hasPermission('lecture.create'))
                <li class="{{ menuActivation(['admin/lecture*', 'admin/live-tution-classes*', 'admin/booked-tution-classes*'], 'active') }}">
                    <a href="#lmanagement" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                    aria-expanded="{{ menuActivation(['admin/lecture*', 'admin/live-tution-classes*', 'admin/booked-tution-classes*'], 'true', 'false') }}"
                    aria-controls="lmanagement">
                        <i class="las la-book"></i>
                        <span>{{ __('Tution Class Management') }}</span>
                    </a>

                    <ul class="sub-menu collapse {{ menuActivation(['admin/lecture*', 'admin/live-tution-classes*', 'admin/booked-tution-classes*'], 'show') }}"
                        id="lmanagement">

                            <li>
                                <a class="{{ menuActivation(['admin/lecture*'], 'active') }}"
                                href="{{ route('lecture.index') }}">{{ __('Tution Classes') }}</a>
                            </li>

                            <li>
                                <a class="{{ menuActivation(['admin/live-tution-classes*'], 'active') }}"
                                href="{{ route('admin.live-tution-classes') }}">{{ __('Live Classes') }}</a>
                            </li>

                            <li>
                                <a class="{{ menuActivation(['admin/booked-tution-classes*'], 'active') }}"
                                href="{{ route('tution-class.slot') }}">{{ __('Booked Tution Slot') }}</a>
                            </li>

                    </ul>
                </li>
                @endif

                 @if(hasPermission('student-queries.delete'))
                <li class="{{ menuActivation(['admin/student-queries', 'admin/student-queries/*'], 'active') }}">
                    <a href="{{ route('student.query') }}">
                        <i class="las la-clipboard-list"></i>
                        <span>{{ __('Student Query') }}</span>
                    </a>
                </li>
                @endif

                @if(hasPermission('do-select-result.view'))
                <li class="{{ menuActivation(['admin/dotest-result', 'admin/dotest-result/*'], 'active') }}">
                    <a href="{{ url('admin/dotest-result') }}">
                        <i class="las la-check-circle"></i>
                        <span>Do Select Student Result</span>
                    </a>
                </li>
                @endif


                @if(hasPermission('course.index') || hasPermission('category.index') || hasPermission('subjects.index') || hasPermission('tag.index') || hasPermission('level.index') || hasPermission('certificates.index'))
                    <li class="{{ menuActivation(['admin/category/*', 'admin/category', 'admin/subjects/*', 'admin/subjects', 'admin/tags/*', 'admin/tag', 'admin/level/*', 'admin/level', 'admin/courses/*', 'admin/courses', 'admin/quizzes*', 'admin/certificates*'], 'active') }}">
                        <a href="#course" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['admin/category/*', 'admin/category', 'admin/subjects/*', 'admin/subjects', 'admin/tag/*', 'admin/tag', 'admin/level/*', 'admin/level', 'admin/courses/*', 'admin/courses', 'admin/quizzes*', 'admin/certificates*'], 'true', 'false') }}"
                           aria-controls="course">
                            <i class="las la-book"></i>
                            <span>{{ __('course') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/category/*', 'admin/category', 'admin/subjects/*', 'admin/subjects', 'admin/tag/*', 'admin/tag', 'admin/level/*', 'admin/level', 'admin/courses/*', 'admin/courses', 'admin/quizzes*', 'admin/certificates*'], 'show') }}"
                            id="course">
                            @if(hasPermission('courses.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/courses/*', 'admin/courses', 'admin/quizzes*'], 'active') }}"
                                       href="{{ route('courses.index') }}">{{ __('course_list') }}</a>
                                </li>
                            @endif




                            @if(hasPermission('subjects.index'))
                                <li><a class="{{ menuActivation(['admin/subjects/*', 'admin/subjects'], 'active') }}"
                                       href="{{ route('subjects.index') }}">{{ __('subject') }}</a></li>
                            @endif
                            @if(hasPermission('tag.index'))
                                <li><a class="{{ menuActivation(['admin/tag/*', 'admin/tag'], 'active') }}"
                                       href="{{ route('tag.index') }}">{{ __('tags') }}</a></li>
                            @endif

                            @if(hasPermission('level.index'))
                                <li><a class="{{ menuActivation(['admin/level/*', 'admin/level'], 'active') }}"
                                       href="{{ route('level.index') }}">{{ __('levels') }}</a></li>
                            @endif

                            @if(hasPermission('certificates.index'))
                                <li><a class="{{ menuActivation(['admin/certificates*'], 'active') }}"
                                       href="{{ route('certificates.index') }}">{{ __('certificates') }}</a></li>
                            @endif
                        </ul>
                    </li>
                @endif


                <!-- company management -->
                 @if(hasPermission('company.index') || hasPermission('company.create') || hasPermission('company.index'))
                     <li>
                        <a class="{{ menuActivation(['admin/company','admin/company/create', 'admin/company/*'], 'active') }}" href="{{ route('company.index') }}">
                            <i class="las la-user-tie"></i>                            
                            <span>{{ __('Company Management') }}</span>
                        </a>
                    </li>
                @endif

                  @if(hasPermission('jobs.index') || hasPermission('jobs.create') || hasPermission('jobs.index'))
                    <li class="{{ menuActivation(['admin/jobs', 'admin/jobs/*', 'admin/jobs/create', 'admin/jobs', 'admin/jobs/*'], 'active') }}">
                        <a href="#jobmanagement" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['admin/jobs', 'admin/jobs/*', 'admin/jobs/create', 'admin/jobs', 'admin/jobs/*'], 'true', 'false') }}"
                           aria-controls="jobmanagement">
                            <i class="las la-user-tie"></i>
                            <span>{{ __('Job Management') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/jobs', 'admin/jobs/*', 'admin/jobs/create', 'admin/jobs', 'admin/jobs/*'], 'show') }}"
                            id="jobmanagement">

                            @if(hasPermission('jobs.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/jobs','admin/jobs/create', 'admin/jobs/*'], 'active') }}"
                                       href="{{ route('jobs.index') }}">{{ __('Job List') }}</a>
                                </li>
                            @endif


                                <li><a class="{{ menuActivation(['admin/all-user-job-list'], 'active') }}"
                                       href="{{ route('all-user-job-list') }}">{{ __('Job Applied List') }}</a></li>

                        </ul>
                    </li>
                @endif


              @php
    $achievePaths = [
        'admin/pre-recorded-tranning',
        'admin/pre-recorded-tranning/*',
        'admin/pre-recorded-tranning/create',
        'admin/pre-recorded-lectures/*',
        'admin/pre-recorded-lectures/create',
        'admin/student-report',
        'admin/class-subjects'
    ];
@endphp

@if(hasPermission('language-training.index') || hasPermission('classes-subject.index'))
    <li class="{{ menuActivation($achievePaths, 'active') }}">
        <a href="#archive360" class="dropdown-icon" data-bs-toggle="collapse" role="button"
           aria-expanded="{{ menuActivation($achievePaths, 'true', 'false') }}"
           aria-controls="archive360">
            <i class="las la-book"></i>
            <span>{{ __('Achieve 360') }}</span>
        </a>

        <ul class="sub-menu collapse {{ menuActivation($achievePaths, 'show') }}" id="archive360">

                                <li>
                                    <a class="{{ menuActivation(['admin/class-subjects','admin/class-subjects/create', 'admin/class-subjects/*'], 'active') }}"
                                       href="{{ route('class-subjects.index') }}">{{ __('Add class Subject') }}</a>
                                </li>


                                <li>
                                    <a class="{{ menuActivation(['admin/pre-recorded-lectures','admin/pre-recorded-lectures/create', 'admin/pre-recorded-lectures/*'], 'active') }}"
                                       href="{{ route('pre-recorded-lectures.index') }}">{{ __('Pr Rrecorded Lectures') }}</a>
                                </li>

       
                       
                <li class="{{ menuActivation(['admin/pre-recorded-tranning', 'admin/pre-recorded-tranning/create', 'admin/pre-recorded-tranning/*'], 'active') }}">
                    <a href="{{ route('pre-recorded-tranning.index') }}">
                        <span>{{ __('Language Training') }}</span>
                    </a>
                </li>

                <li>
                    <a class="{{ menuActivation(['admin/student-report'], 'active') }}" href="{{ route('student-report') }}">
                        <span>{{ __('Expert Guide') }}</span>
                    </a>
                </li>

        </ul>
    </li>
@endif


        @php
    $careerPaths = [
        'admin/resume/*',
        'admin/skill-development',
        'admin/skill-development/*',
        'admin/skill-development/create',
        'admin/career-language-tranning',
        'admin/career-language-tranning/*',
        'admin/career-language-tranning/create',
    ];
@endphp

@if(
    hasPermission('resume.index') ||
    hasPermission('skill-development.index') ||
    hasPermission('language-training.index')
)
    <li class="{{ menuActivation($careerPaths, 'active') }}">
        <a href="#career360" class="dropdown-icon" data-bs-toggle="collapse" role="button"
           aria-expanded="{{ menuActivation($careerPaths, 'true', 'false') }}"
           aria-controls="career360">
            <i class="las la-book"></i>
            <span>{{ __('Career 360') }}</span>
        </a>

        <ul class="sub-menu collapse {{ menuActivation($careerPaths, 'show') }}" id="career360">

                <li class="{{ menuActivation(['admin/resume/*'], 'active') }}">
                    <a href="{{ route('resume.index') }}">
                        <i class="las la-id-card"></i>
                        <span>{{ __('Resume') }}</span>
                    </a>
                </li>

                <li class="{{ menuActivation(['admin/skill-development', 'admin/skill-development/*', 'admin/skill-development/create'], 'active') }}">
                    <a href="{{ route('admin.skill.index') }}">
                        <i class="las la-chalkboard-teacher"></i>
                        <span>{{ __('Skill Development') }}</span>
                    </a>
                </li>
                <li class="{{ menuActivation(['admin/career-language-training', 'admin/career-language-training/*', 'admin/career-language-training/create'], 'active') }}">
                    <a href="{{ route('admin.career-language-training.index') }}">
                        <i class="las la-language"></i> 
                        <span>{{ __('Language Training') }}</span>
                    </a>
                </li>
        </ul>
    </li>
@endif
<!-- career 360 extend -->
@php
    $extendPath = [
        'admin/skill-faqs',
        'admin/skill-faqs/*',
        'admin/skill-discussion',
        'admin/skill-discussion/*',
        'admin/skill-discussion/create',
        'admin/skill-documents',
        'admin/skill-documents/*',
        'admin/language-training-documents',
    ];
@endphp

@if(hasPermission('skill-faqs.create') || hasPermission('skill-discussion.index'))
    <li class="{{ menuActivation($extendPath, 'active') }}">
        <a href="#extend360" class="dropdown-icon" data-bs-toggle="collapse" role="button"
           aria-expanded="{{ menuActivation($extendPath, 'true', 'false') }}"
           aria-controls="extend360">
            <i class="las la-book"></i>
            <span>{{ __('Extend 360') }}</span>
        </a>

        <ul class="sub-menu collapse {{ menuActivation($extendPath, 'show') }}" id="extend360">
                <li class="{{ menuActivation(['admin/skill-faqs', 'admin/skill-faqs/*', 'admin/skill-faqs/create'], 'active') }}">
                    <a href="{{ route('skill-faqs.index') }}">
                        <i class="las la-chalkboard-teacher"></i>
                        <span>{{ __('Skill FAQ') }}</span>
                    </a>
                </li>
                <li class="{{ menuActivation(['admin/skill-discussion', 'admin/skill-discussion/*', 'admin/skill-discussion/create'], 'active') }}">
                    <a href="{{ route('skill-discussion.index') }}">
                        <i class="las la-chalkboard-teacher"></i>
                        <span>{{ __('Skill Discussion') }}</span>
                    </a>
                </li>
                <li class="{{ menuActivation(['admin/skill-documents', 'admin/skill-documents/*', 'admin/skill-documents/create'], 'active') }}">
                    <a href="{{ route('skill-documents.index') }}">
                        <i class="las la-chalkboard-teacher"></i>
                        <span>{{ __('Skill Documents') }}</span>
                    </a>
                </li>
                <li class="{{ menuActivation(['admin/language-training-documents', 'admin/language-training-documents/*', 'admin/language-training-documents/create'], 'active') }}">
                    <a href="{{ route('language-training-documents.index') }}">
                        <i class="las la-chalkboard-teacher"></i>
                        <span>{{ __('Training Documents') }}</span>
                    </a>
                </li>
        </ul>
    </li>
@endif
<!-- 360 extend -->
 
                @if(hasPermission('resume-share-details.index'))
                        <li
                            class="{{ menuActivation(['admin/resume-share-details', 'admin/resume-share-details/*'], 'active') }}">
                            <a href="{{ route('resume-share-details') }}">
                                <i class="las la-book"></i>
                                <span>{{ __('Resume Share Data') }}</span>
                            </a>
                        </li>
                @endif
                @if(hasPermission('students.index'))
                        <li
                            class="{{ menuActivation(['admin/students', 'admin/students/*', 'admin/students/create'], 'active') }}">
                            <a href="{{ route('students.index') }}">
                                <i class="las la-certificate"></i>
                                <span>{{ __('manage_students') }}</span>
                            </a>
                        </li>
                @endif


                    <!-- Subscription -->
                    @if(hasPermission('subscribers.index'))
                    <li
                        class="{{ menuActivation(['admin/subscriptions', 'admin/subscriptions/*', 'admin/subscriptions/create'], 'active') }}">
                        <a href="{{ route('admin.subscriptions.index') }}">
                            <i class="las la-book-open"></i>
                            <span>{{ __('Subscriptions') }}</span>
                        </a>
                    </li>
                    @endif
                    
                    <!-- user-management -->
                    @if(hasPermission('user-management.index'))
                    <li
                        class="{{ menuActivation(['admin/user-management', 'admin/user-management/*', 'admin/user-management/create'], 'active') }}">
                        <a href="{{ route('user-management') }}">
                            <i class="las la-user-tie"></i>
                            <span>{{ __('User Management') }}</span>
                        </a>
                    </li>
                    @endif

                    <!-- expert chat -->
                    @if(hasPermission('expert-chat.index'))
                    <li
                        class="{{ menuActivation(['admin/expert-chat', 'admin/expert-chat/*', 'admin/expert-chat/create'], 'active') }}">
                        <a href="{{ route('expert-chat') }}">
                            <i class="las la-user-tie"></i>
                            <span>{{ __('Expert Chat') }}</span>
                        </a>
                    </li>
                    @endif
                    <!-- system-log -->
                    @if(hasPermission('system-log.index'))
                    <li
                        class="{{ menuActivation(['admin/system-log', 'admin/system-log/*'], 'active') }}">
                        <a href="{{ route('admin.system-log') }}">
                            <i class="las la-clipboard-list"></i>
                            <span>{{ __('System Log') }}</span>
                        </a>
                    </li>
                    @endif

                @if(hasPermission('upcoming-exams.index') || hasPermission('upcoming-exams.create') || hasPermission('exams-category.index'))
                    <li class="{{ menuActivation(['admin/upcoming-exams', 'admin/upcoming-exams/*', 'admin/upcoming-exams/create', 'admin/exams-category', 'admin/exams-category/*'], 'active') }}">
                        <a href="#exammanagement" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['admin/upcoming-exams', 'admin/upcoming-exams/*', 'admin/upcoming-exams/create', 'admin/exams-category', 'admin/exams-category/*'], 'true', 'false') }}"
                           aria-controls="exammanagement">
                            <i class="las la-user-tie"></i>
                            <span>{{ __('Exam Management') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/upcoming-exams', 'admin/upcoming-exams/*', 'admin/upcoming-exams/create', 'admin/exams-category', 'admin/exams-category/*'], 'show') }}"
                            id="exammanagement">

                            @if(hasPermission('upcoming-exams.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/upcoming-exams','admin/upcoming-exams/create', 'admin/upcoming-exams/*'], 'active') }}"
                                       href="{{ route('upcoming-exams.index') }}">{{ __('Exam List') }}</a>
                                </li>
                            @endif
                            @if(hasPermission('exams-category.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/exams-category', 'admin/exams-category/*'], 'active') }}"
                                       href="{{ route('exams-category.index') }}">{{ __('category') }}</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif



                @if(hasPermission('instructors.index') || hasPermission('instructors.create') || hasPermission('expertise.index'))
                    <li class="{{ menuActivation(['admin/instructors', 'admin/instructors/*', 'admin/instructors/create', 'admin/expertise', 'admin/expertise/*'], 'active') }}">
                        <a href="#manageInstructor" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['admin/instructors', 'admin/instructors/*', 'admin/instructors/create', 'admin/expertise', 'admin/expertise/*'], 'true', 'false') }}"
                           aria-controls="manageInstructor">
                            <i class="las la-user-tie"></i>
                            <span>{{ __('manage_instructors') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/instructors', 'admin/instructors/*', 'admin/instructors/create', 'admin/expertise', 'admin/expertise/*'], 'show') }}"
                            id="manageInstructor">

                            @if(hasPermission('instructors.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/instructors','admin/instructors/create', 'admin/instructors/*'], 'active') }}"
                                       href="{{ route('instructors.index') }}">{{ __('instructor_list') }}</a>
                                </li>
                            @endif
                            @if(hasPermission('expertise.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/expertise', 'admin/expertise/*'], 'active') }}"
                                       href="{{ route('expertise.index') }}">{{ __('expertises') }}</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
                @if(hasPermission('organizations.index') || hasPermission('organizations.create'))
                    <li
                        class="{{ menuActivation(['admin/organizations','admin/organizations/create', 'admin/organizations*'], 'active') }}">
                        <a href="{{ route('organizations.index') }}">
                            <i class="las la-school"></i>
                            <span>{{ __('manage_organisation') }}</span>
                        </a>
                    </li>
                @endif

                @if(hasPermission('staffs.index') || hasPermission('roles.index'))
                    <li class="{{ menuActivation(['admin/staffs', 'admin/staffs/create','admin/staffs/*/edit','admin/roles/*/edit', 'admin/roles/create', 'admin/roles'], 'active') }}">
                        <a href="#staff" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['admin/staffs', 'admin/staffs/create','admin/staffs/*/edit','admin/roles/*/edit', 'admin/roles/create', 'admin/roles'], 'true', 'false') }}"
                           aria-controls="staff">
                            <i class="las la-user-friends"></i>
                            <span>{{ __('staff') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/staffs', 'admin/roles/create', 'admin/staffs/create','admin/staffs/*/edit','admin/roles/*/edit', 'admin/roles'], 'show') }}"
                            id="staff">

                            @if(hasPermission('staffs.index'))
                                <li><a class="{{ menuActivation('admin/staff*', 'active') }}"
                                       href="{{ route('staffs.index') }}">{{ __('all_staff') }}</a></li>
                            @endif

                            @if(hasPermission('roles.index'))
                                <li><a class="{{ menuActivation('admin/roles*', 'active') }}"
                                       href="{{ route('roles.index') }}">{{ __('roles') }}</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if(hasPermission('media-library.index'))
                    <li class="{{ menuActivation('admin/media-library', 'active') }}">
                        <a href="{{ route('media-library.index') }}">
                            <i class="las la-images"></i>
                            <span>{{ __('media_library') }}</span>
                        </a>
                    </li>
                @endif

                @if(hasPermission('ai.assistant'))
                    <li class="{{ menuActivation('admin/ai.assistant', 'active') }}">
                        <a href="{{ route('ai.assistant') }}">
                            <i class="las la-robot"></i>
                            <span>{{ __('ai_assistant') }}</span>
                        </a>
                    </li>
                @endif

                @if(hasPermission('blogs.index') || hasPermission('blogs.create') || hasPermission('blog-categories.index'))
                    <li class="{{ menuActivation(['admin/blogs', 'admin/blogs/*', 'admin/blogs/create', 'admin/blog-categories', 'admin/blog-categories/*', 'admin/blog-categories/create'], 'active') }}">
                        <a href="#blog" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['admin/blogs', 'admin/blogs/*', 'admin/blogs/create', 'admin/blog-categories', 'admin/blog-categories/*', 'admin/blog-categories/create'], 'true', 'false') }}"
                           aria-controls="blog">
                            <i class="las la-blog"></i>
                            <span>{{ __('blog') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/blogs', 'admin/blogs/*', 'admin/blogs/create', 'admin/blog-categories', 'admin/blog-categories/*', 'admin/blog-categories/create'], 'show') }}"
                            id="blog">
                            @if(hasPermission('blogs.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/blogs','admin/blogs/*'], 'active') }}"
                                       href="{{ route('blogs.index') }}">{{ __('all_post') }}</a>
                                </li>
                            @endif
                            @if(hasPermission('blog-categories.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/blog-categories', 'admin/blog-categories/*'], 'active') }}"
                                       href="{{ route('blog-categories.index') }}">{{ __('category') }}</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if(hasPermission('payment.gateway'))
                    <li class="{{ menuActivation('admin/payment-gateway', 'active') }}">
                        <a href="{{ route('payment.gateway') }}">
                            <i class="las la-credit-card"></i>
                            <span>{{ __('payment_gateway') }}</span>
                        </a>
                    </li>
                @endif


                @if (setting('wallet_system') && hasPermission('wallet.request'))
                    <li class="{{ menuActivation('admin/wallet-request', 'active') }}">
                        <a href="{{ route('wallet.request') }}">
                            <i class="las la-wallet"></i>
                            <span>{{ __('wallet_request') }}</span>
                        </a>
                    </li>
                @endif
                @if(hasPermission('payouts.method-setting') || hasPermission('payouts.create') || hasPermission('payouts.index'))

                    <li class="{{ menuActivation(array('admin/payouts*'), 'active') }}">
                        <a href="#payout" class="dropdown-icon" data-bs-toggle="collapse"
                           aria-expanded="{{ menuActivation(array('admin/payouts*'), 'true', 'false') }}"
                           aria-controls="otp_settings">
                            <i class="las la-file-invoice-dollar"></i>
                            <span>{{__('payout') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/payouts*'], 'show') }}" id="payout">

                            @if(hasPermission('payouts.method-setting'))
                                <li><a class="{{ menuActivation(['admin/payouts/method-setting'], 'active') }}"
                                       href="{{ route('payouts.method-setting') }}">{{ __('payout_method') }}</a></li>
                            @endif
                            @if(hasPermission('payouts.index'))
                                <li><a class="{{ menuActivation(['admin/payouts','admin/payouts*'], 'active') }}"
                                       href="{{ route('payouts.index') }}">{{ __('payout_request_list') }}</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if(hasPermission('custom-notification.index') || hasPermission('pusher.notification') || hasPermission('onesignal.notification'))
                    <li class="{{ menuActivation(['admin/pusher-notification', 'admin/one-signal-notification', 'admin/custom-notification', 'admin/custom-notification*'], 'active') }}">
                        <a href="#notification" class="dropdown-icon" data-bs-toggle="collapse"
                           aria-expanded="{{ menuActivation(['admin/pusher-notification', 'admin/one-signal-notification', 'admin/custom-notification', 'admin/custom-notification*'], 'true', 'false') }}"
                           aria-controls="otp_settings">
                            <i class="las la-bell"></i>
                            <span>{{ __('notification') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/pusher-notification', 'admin/one-signal-notification', 'admin/custom-notification', 'admin/custom-notification*'], 'show') }}"
                            id="notification">

                            @if(hasPermission('custom-notification.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/custom-notification', 'admin/custom-notification*'], 'active') }}"
                                       href="{{ route('custom-notification.index') }}">{{ __('custom_notification') }}</a>
                                </li>
                            @endif

                            @if(hasPermission('pusher.notification'))
                                <li><a class="{{ menuActivation('admin/pusher-notification', 'active') }}"
                                       href="{{ route('pusher.notification') }}">{{ __('pusher') }}</a></li>
                            @endif

                            @if(hasPermission('onesignal.notification'))
                                <li><a class="{{ menuActivation('admin/one-signal-notification', 'active') }}"
                                       href="{{ route('onesignal.notification') }}">{{ __('onesignal') }}</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if(hasPermission('tickets.index') || hasPermission('student-faqs.index') || hasPermission('departments.index'))
                    <li class="{{ menuActivation(['admin/departments', 'admin/departments/*', 'admin/tickets', 'admin/tickets/*'], 'active') }}">
                        <a href="#support" class="dropdown-icon" data-bs-toggle="collapse"
                           aria-expanded="{{ menuActivation(['admin/departments', 'admin/departments/*', 'admin/tickets', 'admin/tickets/*'], 'true', 'false') }}"
                           aria-controls="support">
                            <i class="las la-headset"></i>
                            <span>{{ __('support') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/departments', 'admin/departments/*', 'admin/tickets', 'admin/tickets/*', 'admin/student-faqs*'], 'show') }}"
                            id="support">

                            @if(hasPermission('tickets.index'))
                                <li><a class="{{ menuActivation(['admin/tickets', 'admin/tickets/*'], 'active') }}"
                                       href="{{ route('tickets.index') }}">{{ __('ticket') }}</a></li>
                            @endif


                            @if(hasPermission('student-faqs.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/student-faqs', 'admin/student-faqs/*'], 'active') }}"
                                       href="{{ route('student-faqs.index') }}">{{ __('faq') }}</a></li>
                            @endif


                            @if(hasPermission('departments.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/departments', 'admin/departments/*'], 'active') }}"
                                       href="{{ route('departments.index') }}">{{ __('department') }}</a></li>
                            @endif
                        </ul>
                    </li>
                @endif
                @if((hasPermission('coupons.index') && setting('coupon_system')) || hasPermission('subscribers.index') || hasPermission('bulk.sms'))
                    <li class="{{ menuActivation(['admin/coupons', 'admin/coupons/*', 'admin/coupons/create', 'admin/subscribers', 'admin/bulk-sms'], 'active') }}">
                        <a href="#coupon" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['admin/coupons', 'admin/coupons/*', 'admin/coupons/create', 'admin/subscribers', 'admin/bulk-sms'], 'true', 'false') }}"
                           aria-controls="coupon">
                            <i class="las la-th"></i>
                            <span>{{ __('marketing') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/coupons', 'admin/coupons/*', 'admin/coupons/create', 'admin/subscribers', 'admin/bulk-sms'], 'show') }}"
                            id="coupon">

                            @if(hasPermission('coupons.index') && setting('coupon_system'))
                                <li>
                                    <a class="{{ menuActivation(['admin/coupons', 'admin/coupons/*'], 'active') }}"
                                       href="{{ route('coupons.index') }}">{{ __('all_coupons') }}</a>
                                </li>
                            @endif

                            @if(hasPermission('subscribers.index'))
                                <li><a class="{{ menuActivation('admin/subscribers', 'active') }}"
                                       href="{{ route('subscribers.index') }}">{{ __('subscribers') }}</a></li>
                            @endif

                            @if(hasPermission('bulk.sms'))
                                <li><a class="{{ menuActivation('admin/bulk-sms', 'active') }}"
                                       href="{{ route('bulk.sms') }}">{{ __('bulk_sms') }}</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if (addon_is_activated('accounts_system') && (hasPermission('accounts.index') || hasPermission('bank-accounts.index') || hasPermission('incomes.index') || hasPermission('expenses.index') || hasPermission('transfers.index')))
                    <li
                        class="{{ menuActivation(
                            [
                                'admin/accounts',
                                'admin/accounts/*',
                                'admin/bank-accounts',
                                'admin/bank-accounts/*',
                                'admin/incomes',
                                'admin/incomes/*',
                                'admin/expenses',
                                'admin/expenses/*',
                                'admin/transfers',
                                'admin/transfers/*',
                            ],
                            'active',
                        ) }}">
                        <a href="#accounts" class="dropdown-icon" data-bs-toggle="collapse"
                           aria-expanded="{{ menuActivation(
                                [
                                    'admin/accounts',
                                    'admin/accounts/*',
                                    'admin/bank-accounts',
                                    'admin/bank-accounts/*',
                                    'admin/incomes',
                                    'admin/incomes/*',
                                    'admin/expenses',
                                    'admin/expenses/*',
                                    'admin/transfers',
                                    'admin/transfers/*',
                                ],
                                'true',
                                'false',
                            ) }}"
                           aria-controls="accounts">
                            <i class="las la-dollar-sign"></i>
                            <span>{{ __('accounts') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(
                            [
                                'admin/accounts',
                                'admin/accounts/*',
                                'admin/bank-accounts',
                                'admin/bank-accounts/*',
                                'admin/incomes',
                                'admin/incomes/*',
                                'admin/expenses',
                                'admin/expenses/*',
                                'admin/transfers',
                                'admin/transfers/*',
                            ],
                            'show',
                        ) }}"
                            id="accounts">
                            @if(hasPermission('accounts.index'))
                                <li><a class="{{ menuActivation(['admin/accounts', 'admin/accounts/*'], 'active') }}"
                                       href="{{ route('accounts.index') }}">{{ __('accounts') }}</a></li>
                            @endif

                            @if(hasPermission('bank-accounts.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/bank-accounts', 'admin/bank-accounts/*'], 'active') }}"
                                       href="{{ route('bank-accounts.index') }}">{{ __('bank_accounts') }}</a>
                                </li>
                            @endif

                            @if(hasPermission('incomes.index'))
                                <li><a class="{{ menuActivation(['admin/incomes', 'admin/incomes/*'], 'active') }}"
                                       href="{{ route('incomes.index') }}">{{ __('income') }}</a></li>
                            @endif

                            @if(hasPermission('expenses.index'))
                                <li><a class="{{ menuActivation(['admin/expenses', 'admin/expenses/*'], 'active') }}"
                                       href="{{ route('expenses.index') }}">{{ __('expense') }}</a></li>
                            @endif

                            @if(hasPermission('transfers.index'))
                                <li><a class="{{ menuActivation(['admin/transfers', 'admin/transfers/*'], 'active') }}"
                                       href="{{ route('transfers.index') }}">{{ __('transfer') }}</a></li>
                            @endif
                        </ul>
                    </li>
                @endif
                @if(hasPermission('backend.admin.report.course_sale') || hasPermission('backend.admin.report.commission_history') || hasPermission('backend.admin.report.payment_history') || hasPermission('backend.admin.report.payout_history') || hasPermission('backend.admin.report.wishlist'))
                    <li class="{{ menuActivation(['admin/book-sale', 'admin/course-sale', 'admin/commission-history', 'admin/payment-history', 'admin/payout-history', 'admin/wishlist'], 'active') }}">
                        <a href="#report" class="dropdown-icon" data-bs-toggle="collapse"
                           aria-expanded="{{ menuActivation(['admin/book-sale', 'admin/course-sale', 'admin/commission-history', 'admin/payment-history', 'admin/payout-history', 'admin/wishlist'], 'true', 'false') }}"
                           aria-controls="report">
                            <i class="las la-clipboard-list"></i>
                            <span>{{ __('reports') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/book-sale', 'admin/course-sale', 'admin/commission-history', 'admin/payment-history', 'admin/payout-history', 'admin/wishlist'], 'show') }}"
                            id="report">

                            @if(hasPermission('backend.admin.report.course_sale'))
                                <li><a class="{{ menuActivation(['admin/course-sale'], 'active') }}"
                                       href="{{ route('backend.admin.report.course_sale') }}">{{ __('course_sale') }}</a>
                                </li>
                            @endif


                            @if(hasPermission('backend.admin.report.commission_history'))
                                <li><a class="{{ menuActivation(['admin/commission-history'], 'active') }}"
                                       href="{{ route('backend.admin.report.commission_history') }}">{{ __('commission_history') }}</a>
                                </li>
                            @endif

                            @if(hasPermission('backend.admin.report.payment_history'))
                                <li><a class="{{ menuActivation(['admin/payment-history'], 'active') }}"
                                       href="{{ route('backend.admin.report.payment_history') }}">{{ __('payment_history') }}</a>
                                </li>
                            @endif

                            @if(hasPermission('backend.admin.report.payout_history'))
                                <li><a class="{{ menuActivation(['admin/payout-history'], 'active') }}"
                                       href="{{ route('backend.admin.report.payout_history') }}">{{ __('payout_history') }}</a>
                                </li>
                            @endif

                            @if(hasPermission('backend.admin.report.wishlist'))
                                <li><a class="{{ menuActivation(['admin/wishlist'], 'active') }}"
                                       href="{{ route('backend.admin.report.wishlist') }}">{{ __('wishlist') }}</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if(hasPermission('onboards.index') || hasPermission('sliders.index') || hasPermission('apikeys.index') || hasPermission('android.setting') || hasPermission('ios.setting') || hasPermission('mobile.gdpr') || hasPermission('mobile.home.screen'))
                    <li id="home-screen"
                        class="{{ menuActivation(['admin/onboards','admin/onboards/*', 'admin/android-setting', 'admin/sliders','admin/sliders/*', 'admin/apikeys', 'admin/android', 'admin/ios*', 'admin/mobile-home-screen', 'admin/mobile-gdpr'], 'active') }}">
                        <a href="#mobileApp" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['admin/onboards', 'admin/onboards/*','admin/android-setting', 'admin/sliders','admin/sliders/*', 'admin/apikeys', 'admin/android', 'admin/ios*', 'admin/mobile-home-screen', 'admin/mobile-gdpr'], 'true', 'false') }}"
                           aria-controls="mobileApp">
                            <i class="las la-mobile"></i>
                            <span>{{ __('mobile_app_settings') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/onboards', 'admin/onboards/*','admin/android-setting','admin/sliders/*', 'admin/sliders', 'admin/apikeys*', 'admin/android', 'admin/ios*', 'admin/mobile-home-screen', 'admin/mobile-gdpr'], 'show') }}"
                            id="mobileApp">

                            @if(hasPermission('onboards.index'))
                                <li><a class="{{ menuActivation('admin/onboards*', 'active') }}"
                                       href="{{ route('onboards.index') }}">{{ __('on_board') }}</a></li>
                            @endif

                            @if(hasPermission('sliders.index'))
                                <li><a class="{{ menuActivation('admin/sliders*', 'active') }}"
                                       href="{{ route('sliders.index') }}">{{ __('slider') }}</a></li>
                            @endif

                            @if(hasPermission('apikeys.index'))
                                <li><a class="{{ menuActivation('admin/apikeys*', 'active') }}"
                                       href="{{ route('apikeys.index') }}">{{ __('api_settings') }}</a></li>
                            @endif

                            @if(hasPermission('android.setting'))
                                <li><a class="{{ menuActivation('admin/android-setting', 'active') }}"
                                       href="{{ route('android.setting') }}">{{ __('android_settings') }}</a></li>
                            @endif

                            @if(hasPermission('ios.setting'))
                                <li><a class="{{ menuActivation('admin/ios*', 'active') }}"
                                       href="{{ route('ios.setting') }}">{{ __('ios_setting') }}</a></li>
                            @endif

                            @if(hasPermission('mobile.gdpr'))
                                <li><a class="{{ menuActivation('admin/mobile-gdpr', 'active') }}"
                                       href="{{ route('mobile.gdpr') }}">{{ __('gdpr') }}</a></li>
                            @endif

                            @if(hasPermission('mobile.home.screen'))
                                <li><a class="{{ menuActivation('admin/mobile-home-screen', 'active') }}"
                                       href="{{ route('mobile.home.screen') }}">{{ __('home_screen_settings') }}</a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif
                @if(hasPermission('pages.index') || hasPermission('success-stories.index') || hasPermission('testimonials.index') || hasPermission('brands.index'))
                    <li class="{{ menuActivation(['admin/success-stories*', 'admin/pages', 'admin/create-404*', 'admin/pages*', 'admin/testimonials*', 'admin/brands*'], 'active') }}">
                        <a href="#cms_settings" class="dropdown-icon" data-bs-toggle="collapse"
                           aria-expanded="{{ menuActivation(['admin/success-stories*', 'admin/create-404*', 'admin/pages', 'admin/pages*', 'admin/testimonials*', 'admin/brands*'], 'true', 'false') }}"
                           aria-controls="cms_settings">
                            <i class="las la-layer-group"></i>
                            <span>{{ __('cms') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/success-stories*', 'admin/create-404*', 'admin/pages', 'admin/pages*', 'admin/testimonials*', 'admin/brands*'], 'show') }}"
                            id="cms_settings">

                            @if(hasPermission('pages.index'))
                                <li><a class="{{ menuActivation('admin/pages*', 'active') }}"
                                       href="{{ route('pages.index') }}">{{ __('all_pages') }}</a></li>
                            @endif

                            @if(hasPermission('success-stories.index'))
                                <li><a class="{{ menuActivation('admin/success-stories*', 'active') }}"
                                       href="{{ route('success-stories.index') }}">{{ __('success_story') }}</a></li>
                            @endif

                            @if(hasPermission('testimonials.index'))
                                <li><a class="{{ menuActivation('admin/testimonials*', 'active') }}"
                                       href="{{ route('testimonials.index') }}">{{ __('testimonial') }}</a></li>
                            @endif
                            @if(hasPermission('brands.index'))
                                <li><a class="{{ menuActivation('admin/brands*', 'active') }}"
                                       href="{{ route('brands.index') }}">{{ __('brands') }}</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if(hasPermission('website.themes') || hasPermission('theme.options') || hasPermission('header.logo') || hasPermission('hero.section') || hasPermission('footer.social-links') ||
                    hasPermission('website.cta') || hasPermission('website.popup') || hasPermission('website.seo') || hasPermission('custom.js') || hasPermission('website.instructor_content') ||
                    hasPermission('custom.css') || hasPermission('admin.firebase') || hasPermission('chat.messenger') || hasPermission('google.setup') || hasPermission('fb.pixel') || hasPermission('gdpr') ||
                    hasPermission('home.page.builder') || hasPermission('home.services.detailn'))

                    <li class="{{ menuActivation(
                        [
                            'admin/home-page',
                            'admin/services-detailn',
                            'admin/call-to-action',
                            'admin/social-link-setting',
                            'admin/newsletter-setting',
                            'admin/useful-link-setting',
                            'admin/resource-link-setting',
                            'admin/quick-link-setting',
                            'admin/apps-link-setting',
                            'admin/payment-banner-setting',
                            'admin/copyright-setting',
                            'admin/become-instructor-content',
                            'admin/header-logo',
                            'admin/theme-options',
                            'admin/website-themes',
                            'admin/website-popup',
                            'admin/website-seo',
                            'admin/google-setup',
                            'admin/custom-js',
                            'admin/custom-css',
                            'admin/facebook-pixel',
                            'admin/gdpr',
                            'admin/header-menu',
                            'admin/hero-section',
                            'admin/header-topbar',
                            'admin/header-footer',
                            'admin/header-content',
                            'admin/footer-menu',
                            'admin/firebase',
                            'admin/storage-setting',
                            'admin/chat-messenger',
                        ],
                        'active',
                    ) }}">
                        <a href="#website_settings" class="dropdown-icon" data-bs-toggle="collapse"
                           aria-expanded="{{ menuActivation(
                            [
                                'admin/home-page',
                                'admin/services-detailn',
                                'admin/social-link-setting',
                                'admin/newsletter-setting',
                                'admin/useful-link-setting',
                                'admin/resource-link-setting',
                                'admin/quick-link-setting',
                                'admin/apps-link-setting',
                                'admin/payment-banner-setting',
                                'admin/copyright-setting',
                                'admin/become-instructor-content',
                                'admin/call-to-action',
                                'admin/header-logo',
                                'admin/theme-options',
                                'admin/website-themes',
                                'admin/website-popup',
                                'admin/website-seo',
                                'admin/google-setup',
                                'admin/custom-js',
                                'admin/custom-css',
                                'admin/header-topbar',
                                'admin/facebook-pixel',
                                'admin/header-menu',
                                'admin/hero-section',
                                'admin/gdpr',
                                'admin/header-footer',
                                'admin/header-content',
                                'admin/footer-menu',
                                'admin/firebase',
                                'admin/storage-setting',
                                'admin/chat-messenger',
                            ],
                            'true',
                            'false',
                        ) }}"
                           aria-controls="website_settings">
                            <i class="las la-tools"></i>
                            <span>{{ __('website_settings') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(
                        [
                            'admin/home-page',
                            'admin/services-detailn',
                            'admin/become-instructor-content',
                            'admin/call-to-action',
                            'admin/social-link-setting',
                            'admin/newsletter-setting',
                            'admin/useful-link-setting',
                            'admin/resource-link-setting',
                            'admin/quick-link-setting',
                            'admin/apps-link-setting',
                            'admin/payment-banner-setting',
                            'admin/copyright-setting',
                            'admin/header-topbar',
                            'admin/header-logo',
                            'admin/theme-options',
                            'admin/website-themes',
                            'admin/website-popup',
                            'admin/website-seo',
                            'admin/google-setup',
                            'admin/custom-js',
                            'admin/custom-css',
                            'admin/facebook-pixel',
                            'admin/gdpr',
                            'admin/header-topbar',
                            'admin/header-menu',
                            'admin/header-footer',
                            'admin/header-content',
                            'admin/hero-section',
                            'admin/footer-menu',
                            'admin/firebase',
                            'admin/storage-setting',
                            'admin/chat-messenger',
                        ],
                        'show',
                    ) }}"
                            id="website_settings">

                            @if(hasPermission('website.themes'))
                                <li><a class="{{ menuActivation('admin/website-themes', 'active') }}"
                                       href="{{ route('website.themes') }}">{{ __('website_themes') }}</a></li>
                            @endif

                            @if(hasPermission('theme.options'))
                                <li><a class="{{ menuActivation('admin/theme-options', 'active') }}"
                                       href="{{ route('theme.options') }}">{{ __('theme_options') }}</a></li>
                            @endif

                            @if(hasPermission('header.logo'))
                                <li>
                                    <a class="{{ menuActivation(['admin/header-logo', 'admin/header-topbar', 'admin/header-menu'], 'active') }}"
                                       href="{{ route('header.logo') }}">{{ __('header_content') }}</a></li>
                            @endif

                            @if(hasPermission('hero.section'))
                                <li><a class="{{ menuActivation('admin/hero-section', 'active') }}"
                                       href="{{ route('hero.section') }}">{{ __('hero_section') }}</a></li>
                            @endif

                            @if(hasPermission('footer.social-links'))
                                <li><a class="{{ menuActivation([
                                'admin/social-link-setting',
                                'admin/newsletter-setting',
                                'admin/useful-link-setting',
                                'admin/resource-link-setting',
                                'admin/quick-link-setting',
                                'admin/apps-link-setting',
                                'admin/payment-banner-setting',
                                'admin/copyright-setting'
                            ], 'active') }}"
                                       href="{{ route('footer.social-links') }}">{{ __('footer_content') }}</a></li>
                            @endif

                            @if(hasPermission('website.cta'))
                                <li><a class="{{ menuActivation('admin/call-to-action', 'active') }}"
                                       href="{{ route('website.cta') }}">{{ __('call_to_action_content') }}</a></li>
                            @endif

                            @if(hasPermission('website.popup'))
                                <li><a class="{{ menuActivation('admin/website-popup', 'active') }}"
                                       href="{{ route('website.popup') }}">{{ __('website_popup') }}</a></li>
                            @endif

                            @if(hasPermission('website.seo'))
                                <li><a class="{{ menuActivation('admin/website-seo', 'active') }}"
                                       href="{{ route('website.seo') }}">{{ __('website_seo') }}</a></li>
                            @endif
                            @if(hasPermission('custom.css'))
                                <li><a class="{{ menuActivation('admin/custom-css', 'active') }}"
                                       href="{{ route('custom.css') }}">{{ __('custom_css') }}</a></li>
                            @endif
                            @if(hasPermission('custom.js'))
                                <li><a class="{{ menuActivation('admin/custom-js', 'active') }}"
                                       href="{{ route('custom.js') }}">{{ __('custom_js') }}</a></li>
                            @endif

                            @if(hasPermission('website.instructor_content'))
                                <li><a class="{{ menuActivation('admin/become-instructor-content', 'active') }}"
                                       href="{{ route('website.instructor_content') }}">{{ __('instructor_content') }}</a>
                                </li>
                            @endif

                            @if(hasPermission('google.setup'))
                                <li><a class="{{ menuActivation('admin/google-setup', 'active') }}"
                                       href="{{ route('google.setup') }}">{{ __('google_setup') }}</a></li>
                            @endif

                            @if(hasPermission('fb.pixel'))
                                <li><a class="{{ menuActivation('admin/facebook-pixel', 'active') }}"
                                       href="{{ route('fb.pixel') }}">{{ __('fb_pixel') }}</a></li>
                            @endif

                            @if(hasPermission('gdpr'))
                                <li><a class="{{ menuActivation('admin/gdpr', 'active') }}"
                                       href="{{ route('gdpr') }}">{{ __('gdpr') }}</a></li>
                            @endif
                            @if(hasPermission('admin.firebase'))
                                <li><a class="{{ menuActivation('admin/firebase', 'active') }}"
                                       href="{{ route('admin.firebase') }}">{{ __('firebase') }}</a></li>
                            @endif
                            @if(hasPermission('chat.messenger'))
                                <li><a class="{{ menuActivation('admin/chat-messenger', 'active') }}"
                                       href="{{ route('chat.messenger') }}">{{ __('chat_messenger') }}</a></li>
                            @endif
                            @if(hasPermission('home.page.builder'))
                                <li><a class="{{ menuActivation('admin/home-page', 'active') }}"
                                       href="{{ route('home.page.builder') }}">{{ __('home_page_builder') }}</a></li>
                            @endif
                          {{--   @if(hasPermission('home.services.detailn'))
                                <li><a class="{{ menuActivation('admin/services-detailn', 'active') }}"
                                       href="{{ route('home.services.detailn') }}">{{ __('Services Detail') }}</a></li>
                            @endif   --}}
                        </ul>
                    </li>
                @endif

                @if(hasPermission('offline-methods.index'))
                    <li class="{{ menuActivation(['admin/offline-methods', 'admin/offline-methods*'], 'active') }}">
                        <a href="#offlineMethod" class="dropdown-icon" data-bs-toggle="collapse"
                           aria-expanded="{{ menuActivation(['admin/offline-methods', 'admin/offline-methods*'], 'true', 'false') }}"
                           aria-controls="offlineMethod">
                            <i class="las la-money-bill"></i>
                            <span>{{ __('offline_payment') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/offline-methods', 'admin/offline-methods*'], 'show') }}"
                            id="offlineMethod">
                            @if(hasPermission('offline-methods.index'))
                                <li>
                                    <a class="{{ menuActivation(['admin/offline-methods', 'admin/offline-methods*'], 'active') }}"
                                       href="{{ route('offline-methods.index') }}">{{ __('payment_methods') }}</a></li>
                            @endif
                        </ul>
                    </li>
                @endif
                @if(hasPermission('email.template') || hasPermission('email.server-configuration'))
                    <li class="{{ menuActivation(['admin/email/server-configuration*', 'admin/email/template*'], 'active') }}">
                        <a href="#emailSetting" class="dropdown-icon" data-bs-toggle="collapse"
                           aria-expanded="{{ menuActivation(['admin/email/server-configuration*', 'admin/email/template*'], 'true', 'false') }}"
                           aria-controls="emailSetting">
                            <i class="las la-envelope"></i>
                            <span>{{ __('email_settings') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/email/server-configuration*', 'admin/email/template*'], 'show') }}"
                            id="emailSetting">

                            @if(hasPermission('email.template'))
                                <li><a class="{{ menuActivation('admin/email/template*', 'active') }}"
                                       href="{{ route('email.template') }}">{{ __('email_template') }}</a></li>
                            @endif

                            @if(hasPermission('email.server-configuration'))
                                <li><a class="{{ menuActivation('admin/email/server-configuration*', 'active') }}"
                                       href="{{ route('email.server-configuration') }}">{{ __('server_configuration') }}</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
                @if(hasPermission('otp.setting') || hasPermission('sms.templates'))
                    <li class="{{ menuActivation(['admin/otp-setting', 'admin/sms-templates'], 'active') }}">
                        <a href="#otp_settings" class="dropdown-icon" data-bs-toggle="collapse"
                           aria-expanded="{{ menuActivation(['admin/otp-setting', 'admin/sms-templates'], 'true', 'false') }}"
                           aria-controls="otp_settings">
                            <i class="las la-sms"></i>
                            <span>{{ __('sms_otp') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/otp-setting', 'admin/sms-templates'], 'show') }}"
                            id="otp_settings">
                            @if(hasPermission('otp.setting'))
                                <li><a class="{{ menuActivation('admin/otp-setting', 'active') }}"
                                       href="{{ route('otp.setting') }}">{{ __('otp_setting') }}</a></li>
                            @endif
                            @if(hasPermission('sms.templates'))
                                <li><a class="{{ menuActivation('admin/sms-templates', 'active') }}"
                                       href="{{ route('sms.templates') }}">{{ __('sms_templates') }}</a></li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if(hasPermission('general.setting') || hasPermission('preference') || hasPermission('currencies.index') || hasPermission('languages.index') || hasPermission('admin.cache') ||
                    hasPermission('admin.panel-setting') || hasPermission('storage.setting') || hasPermission('miscellaneous.setting') ||
                    hasPermission('ai_writer.setting') || hasPermission('countries.index') || hasPermission('states.index') || hasPermission('cities.index') || hasPermission('admin.refund'))

                    <li class="{{ menuActivation(['admin/currencies','admin/countries','admin/states','admin/cities', 'admin/ai-writer-setting', 'admin/languages','admin/language/*', 'admin/system-setting', 'admin/cache','admin/preference', 'admin/storage-setting', 'admin/panel-setting', 'admin/miscellaneous-setting', 'admin/refund-setting'], 'active') }}">
                        <a href="#settingTools" class="dropdown-icon" data-bs-toggle="collapse"
                           aria-expanded="{{ menuActivation(['admin/currencies','admin/countries','admin/states','admin/cities', 'admin/ai-writer-setting', 'admin/languages','admin/language/*', 'admin/system-setting', 'admin/cache', 'admin/preference', 'admin/storage-setting', 'admin/panel-setting', 'admin/miscellaneous-setting', 'admin/refund-setting'], 'true', 'false') }}"
                           aria-controls="settingTools">
                            <i class="las la-cog"></i>
                            <span>{{ __('system_setting') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/currencies','admin/countries','admin/states','admin/cities', 'admin/ai-writer-setting', 'admin/languages','admin/language/*', 'admin/system-setting', 'admin/cache', 'admin/preference', 'admin/storage-setting', 'admin/panel-setting', 'admin/miscellaneous-setting', 'admin/refund-setting'], 'show') }}"
                            id="settingTools">
                            @if(hasPermission('general.setting'))
                                <li><a class="{{ menuActivation('admin/system-setting', 'active') }}"
                                       href="{{ route('general.setting') }}">{{ __('general_setting') }}</a></li>
                            @endif

                            @if(hasPermission('preference'))
                                <li><a href="{{ route('preference') }}"
                                       class="{{ menuActivation('admin/preference', 'active') }}">{{ __('preference') }}</a>
                                </li>
                            @endif

                            @if(hasPermission('currencies.index'))
                                <li><a class="{{ menuActivation('admin/currencies', 'active') }}"
                                       href="{{ route('currencies.index') }}">{{ __('currency') }}</a></li>
                            @endif


                            @if(hasPermission('languages.index'))
                                <li><a class="{{ menuActivation(['admin/languages','admin/language/*'], 'active') }}"
                                       href="{{ route('languages.index') }}">{{ __('language_settings') }}</a></li>
                            @endif

                            @if(hasPermission('admin.cache'))
                                <li><a class="{{ menuActivation('admin/cache', 'active') }}"
                                       href="{{ route('admin.cache') }}">{{ __('cache_setting') }}</a></li>
                            @endif

                            @if(hasPermission('admin.panel-setting'))
                                <li><a class="{{ menuActivation('admin/panel-setting', 'active') }}"
                                       href="{{ route('admin.panel-setting') }}">{{ __('admin_panel_setting') }}</a>
                                </li>
                            @endif

                            @if(hasPermission('storage.setting'))
                                <li><a class="{{ menuActivation('admin/storage-setting', 'active') }}"
                                       href="{{ route('storage.setting') }}">{{ __('storage_setting') }}</a></li>
                            @endif

                            {{-- @if('admin.refund')
                                <li><a class="{{ menuActivation('admin/refund-setting', 'active') }}"
                                        href="{{ route('admin.refund') }}">{{ __('refund_setting') }}</a></li>
                            @endif --}}

                            @if(hasPermission('miscellaneous.setting'))
                                <li><a class="{{ menuActivation('admin/miscellaneous-setting', 'active') }}"
                                       href="{{ route('miscellaneous.setting') }}">{{ __('miscellaneous') }}</a></li>
                            @endif

                            @if(hasPermission('ai_writer.setting'))
                                <li><a class="{{ menuActivation('admin/ai-writer-setting', 'active') }}"
                                       href="{{ route('ai_writer.setting') }}">{{ __('open_ai_setting') }}</a></li>
                            @endif
                            @if(hasPermission('countries.index'))
                                <li><a class="{{ menuActivation('admin/countries', 'active') }}"
                                       href="{{ route('countries.index') }}">{{ __('country') }}</a></li>
                            @endif
                            @if(hasPermission('states.index'))
                                <li><a class="{{ menuActivation('admin/states', 'active') }}"
                                       href="{{ route('states.index') }}">{{ __('state') }}</a></li>
                            @endif
                            @if(hasPermission('cities.index'))
                                <li><a class="{{ menuActivation('admin/cities', 'active') }}"
                                       href="{{ route('cities.index') }}">{{ __('city') }}</a></li>
                            @endif
                        </ul>
                    </li>
                @endif
                @if(hasPermission('addon.index'))
                    <li class="{{ menuActivation('admin/addon', 'active') }}">
                        <a href="{{ route('addon.index') }}">
                            <i class="las la-puzzle-piece"></i>
                            <span>{{ __('addon') }}</span>
                        </a>
                    </li>
                @endif
                @if(hasPermission('system.edit') || hasPermission('server.info'))
                    <li class="{{ menuActivation(['admin/server-info', 'admin/system-info', 'admin/extension-library', 'admin/file-system-permission', 'admin/system-update'], 'active') }}">
                        <a href="#utility" class="dropdown-icon" data-bs-toggle="collapse"
                           aria-expanded="{{ menuActivation(['admin/server-info', 'admin/system-info', 'admin/extension-library', 'admin/file-system-permission', 'admin/system-update'], 'true', 'false') }}"
                           aria-controls="utility">
                            <i class="las la-cogs"></i>
                            <span>{{ __('utility') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['admin/server-info', 'admin/system-info', 'admin/extension-library', 'admin/file-system-permission', 'admin/system-update'], 'show') }}"
                            id="utility">

                            @if(hasPermission('system.edit'))
                                <li><a class="{{ menuActivation(['admin/system-update'], 'active') }}"
                                       href="{{ route('system.update') }}">{{ __('system_update') }}</a></li>
                            @endif

                            @if(hasPermission('server.info'))
                                <li>
                                    <a class="{{ menuActivation(['admin/server-info', 'admin/system-info', 'admin/extension-library', 'admin/file-system-permission'], 'active') }}"
                                       href="{{ route('server.info') }}">{{ __('server_information') }}</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</header>
