<header class="navbar-dark-v1">
    <div class="header-position">
        <span class="sidebar-toggler">
            <i class="las la-times"></i>
        </span>
        <div class="dashboard-logo d-flex justify-content-center align-items-center py-20">
            <a class="logo-top" href="{{ route('company.dashboard') }}">
                <img
                    src="{{ asset('public/logo.png') }}"
                    alt="Logo" height="30">
            </a>            
        </div>
        <nav class="side-nav">
            <ul>
                <li class="{{ menuActivation(['company'], 'active') }}">
                    <a href="{{ route('company.dashboard') }}" role="button" aria-expanded="false"
                        aria-controls="dashboard">
                        <i class="las la-tachometer-alt"></i>
                        <span>{{ __('dashboard') }}</span>
                    </a>
                </li>                
               
                    <li class="{{ menuActivation(['company/jobs', 'company/jobs/*', 'company/jobs/create', 'company/jobs', 'company/jobs/*'], 'active') }}">
                        <a href="#jobmanagement" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['company/jobs', 'company/jobs/*', 'company/jobs/create', 'company/jobs', 'company/jobs/*'], 'true', 'false') }}"
                           aria-controls="jobmanagement">
                            <i class="las la-user-tie"></i>
                            <span>{{ __('Job Management') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['company/jobs', 'company/jobs/*', 'company/jobs/create', 'company/jobs', 'company/jobs/*'], 'show') }}"
                            id="jobmanagement">

                                <li>
                                    <a class="{{ menuActivation(['company/jobs','company/jobs/create', 'company/jobs/*'], 'active') }}"
                                       href="{{ route('company.jobs.index') }}">{{ __('Job List') }}</a>
                                </li>

                                <li>
                                    <a class="{{ menuActivation(['company/job-applications'], 'active') }}"
                                       href="{{ route('company.job-applications') }}">{{ __('Job Applied List') }}
                                    </a>
                            </li>

                        </ul>
                    </li>
                    
                    <li class="{{ menuActivation(['company/quiz', 'company/quiz/*', 'company/quiz/create', 'company/quiz', 'company/quiz/*'], 'active') }}">
                        <a href="#quizmanagement" class="dropdown-icon" data-bs-toggle="collapse" role="button"
                           aria-expanded="{{ menuActivation(['company/quiz', 'company/quiz/*', 'company/quiz/create', 'company/quiz', 'company/quiz/*'], 'true', 'false') }}"
                           aria-controls="quizmanagement">
                            <i class="las la-book"></i>
                            <span>{{ __('Quiz Management') }}</span>
                        </a>
                        <ul class="sub-menu collapse {{ menuActivation(['company/quiz', 'company/quiz/*', 'company/quiz/create', 'company/quiz', 'company/quiz/*'], 'show') }}"
                            id="quizmanagement">

                                <li>
                                    <a class="{{ menuActivation(['company/quiz','company/quiz/create', 'company/quiz/*'], 'active') }}"
                                       href="{{ route('company.quiz.index') }}">{{ __('Quiz List') }}</a>
                                </li>                                
                                <li>
                                    <a class="{{ menuActivation(['company/invitation','company/invitation/create', 'company/invitation/*'], 'active') }}"
                                       href="{{ route('company.invitation') }}">{{ __('Quiz Invitation') }}</a>
                                </li>                                

                        </ul>
                    </li>  

                    <li class="{{ menuActivation(['company'], 'active') }}">
                    <a href="{{ route('company.dotest.index') }}" role="button" aria-expanded="false"
                        aria-controls="dashboard">
                        <i class="las la-tachometer-alt"></i>
                        <span>{{ __('Do Test') }}</span>
                    </a>
                </li>  
                
                
            </ul>
        </nav>
    </div>
</header>
