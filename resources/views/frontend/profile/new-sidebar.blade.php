<link rel="stylesheet" href="{{static_asset('frontend/css/report-sidebar.css')}}?v={{ time() }}">
<div class="sidebar">
    <a href="{{ route('graphic-report-card') }}">Dashboard</a>
    <a href="{{ route('expert-advice') }}">Expert Advice</a>
    <a href="{{ route('achieve.student.history') }}">Career Target</a>
     <a href="{{ url('graphic-report?dashboard=classes') }}">Classes Report</a>  
     <a href="{{ route('monthly-test') }}">Monthly Test</a>
     <a href="{{ route('test.results.history') }}">Monthly Test Result</a>
     <a href="{{ route('digital-report-card-final') }}">Latest Monthly Digital Report Card </a>
    <a href="{{ route('mathematical-ability') }}">Mathematical Ability</a>
    <a href="{{ route('language-mastery') }}">Language Mastery</a>
    <a href="{{ route('problem-solving-ability') }}">Problem solving Ability</a>
    <a href="{{ route('iqlevel') }}">IQ Level</a>
    <a href="{{ route('future-ready') }}">Future Ready</a>
    <a href="{{ route('global-rank') }}">Global Rank</a>
    <a href="{{ route('ask-expert.student', ['dashboard' => 'student']) }}">Ask To Expert</a>
  </div>