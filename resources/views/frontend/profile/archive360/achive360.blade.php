@extends('frontend.layouts.master')

@section('content')
@php
    use Carbon\Carbon;

    $mid = App\Models\SubscriptionModule::where('module_name', 'Achieve 360 Full Package')->first();
    $hasSubscription = false;

    if ($mid) {
        $hasSubscription = App\Models\PurchasedLecture::where('user_id', auth()->id())
            ->where('lecture_id', $mid->id)
            ->where('payment_status', 'success')
            ->whereDate('start_date', '<=', Carbon::now())
            ->whereDate('end_date', '>=', Carbon::now())
            ->exists();
    }

    $tabs = [
        ['id' => 'marks', 'label' => '➕ Add Marks'],
        ['id' => 'report', 'label' => '📊 Graphical Digital Report Card'],
        ['id' => 'lecture', 'label' => '🎥 Online Lecture Delivery'],
        ['id' => 'language', 'label' => '🗣 Language Training'],
        ['id' => 'tests', 'label' => '📝 Quarterly Academic Tests'],
        ['id' => 'guidance', 'label' => '🧠 Expert Guidance'],
    ];
@endphp

<div x-data="{ openTabs: false, activeTab: 'marks' }" class="flex min-h-screen">

    {{-- LEFT SIDEBAR MENU --}}
    <aside class="w-64 bg-white border-r p-4">
        <ul class="space-y-2">
            {{-- Toggle Tabs --}}
            <li>
                <button 
                    @click="openTabs = !openTabs" 
                    class="w-full text-left px-4 py-2 bg-blue-100 text-blue-700 font-semibold rounded hover:bg-blue-200"
                >
                    🎯 Achieve 360
                </button>
            </li>

            {{-- TABS SHOWN ON CLICK --}}
            <template x-if="openTabs">
                <div class="mt-4 space-y-2">
                    @foreach($tabs as $tab)
                        <button 
                            @click="activeTab = '{{ $tab['id'] }}'" 
                            :class="activeTab === '{{ $tab['id'] }}' 
                                ? 'bg-blue-600 text-white' 
                                : 'bg-gray-100 text-gray-800 hover:bg-gray-200'" 
                            class="w-full text-left px-4 py-2 rounded transition"
                        >
                            {{ $tab['label'] }}
                        </button>
                    @endforeach
                </div>
            </template>
        </ul>
    </aside>

    {{-- MAIN CONTENT RIGHT SIDE --}}
    <main class="flex-1 p-6 bg-gray-50">
        @foreach($tabs as $tab)
            <div x-show="activeTab === '{{ $tab['id'] }}'" x-transition>
                <h2 class="text-xl font-bold mb-4">{{ $tab['label'] }}</h2>

                @if($hasSubscription)
                    <div class="bg-white p-4 rounded shadow">
                        <p class="text-gray-700">Showing content for <strong>{{ $tab['label'] }}</strong>.</p>
                        {{-- You can replace this with includes or real data --}}
                    </div>
                @else
                    <div class="bg-white p-4 rounded shadow flex justify-between items-center">
                        <span class="text-gray-500">This feature is locked. Upgrade to access.</span>
                        <a href="{{ route('course.getdetails','achieve-360') }}" class="text-red-500 flex items-center">
                            Unlock Now
                            <svg xmlns="http://www.w3.org/2000/svg" class="ml-1 w-5 h-5" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm6-10a4 4 0 00-8 0v2h8V9z" />
                            </svg>
                        </a>
                    </div>
                @endif
            </div>
        @endforeach
    </main>
</div>

{{-- AlpineJS --}}
<script src="//unpkg.com/alpinejs" defer></script>
@endsection
