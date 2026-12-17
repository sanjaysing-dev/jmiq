@extends('frontend.layouts.master')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Available Subscription Modules</h2>

    <div class="row">
        @forelse ($modules as $module)
            @if(auth()->user()->education == 'student' && $module->module_name == 'Achieve 360 Full Package')
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if($module->image)
                            <img src="{{ asset('storage/' . $module->image) }}" class="card-img-top" alt="{{ $module->module_name }}">
                        @else
                            <img src="{{ asset('default-module.jpg') }}" class="card-img-top" alt="Default image">
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $module->module_name }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($module->description, 100) }}</p>

                            @php
                                $userCountry = auth()->user()->country->name ?? null;
                                $isIndia = strtolower($userCountry) === 'india';
                                $currencySymbol = $isIndia ? '₹' : '$';
                                $basePrice = $isIndia ? $module->price_inr : $module->price_usd;
                            @endphp

                            <form action="{{ route('subscription.subscribe', $module->id) }}" method="GET" class="mt-auto d-flex flex-column">
                                @csrf
                                <div class="mb-2">
                                    <label for="years_{{ $module->id }}" class="form-label"><strong>Select Duration:</strong></label>
                                    <select name="years" id="years_{{ $module->id }}">
                                        <option value="1">
                                            1 Year ({{ $currencySymbol }}{{ number_format($basePrice, 2) }})
                                        </option>
                                    </select>
                                </div>

                                <p class="text-secondary small mb-2">
                                    <i class="bi bi-calendar"></i>
                                    Subscription is valid for 1 year from the purchase date.
                                </p>

                                <button type="submit" class="btn btn-primary w-100">
                                    Subscribe Now
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <p class="text-muted">No modules available at the moment.</p>
        @endforelse
    </div>
</div>
@endsection
