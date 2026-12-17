@extends('frontend.layouts.master')
@section('title', 'Career 360 Program')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Skill Development Courses</h2>

    <div class="row">
        @forelse($skills as $skill)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <a href="skill-development/{{ $skill->slug }}"><img src="{{ asset('storage/' . $skill->thumbnail) }}" class="card-img-top" alt="{{ $skill->title }}"></a>
                    <div class="card-body">
                        <h5 class="card-title"><a href="skill-development/{{ $skill->slug }}">{{ $skill->title }}</a></h5>
                        <p class="card-text"><strong>Price:</strong> ₹{{ $skill->price }}</p>
                        <a href="skill-development/{{ $skill->slug }}" class="btn btn-primary">Details</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p>No skill development courses found.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
