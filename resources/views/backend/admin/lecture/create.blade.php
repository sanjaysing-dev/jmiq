@extends('backend.layouts.master')
@section('title', __('Create New Lecture'))
@section('content')
<section class="oftions">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('New Tution Class') }}</h3>
                <div class="bg-white redious-border p-20 p-sm-30">
                    <form action="{{ route('lecture.store') }}" method="POST" class="form" id="tution_classes" enctype="multipart/form-data">
                        @csrf
                        @if ($errors->has('error'))
                            <div class="alert alert-danger">
                                {{ $errors->first('error') }}
                            </div>
                        @endif
                        <div class="row gx-20 add-coupon">
                           <!-- Course Dropdown -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="class_id" class="form-label">{{ __('Class') }}</label>
                                    <select name="class_id" id="class_id" class="form-control rounded-2">
                                        <option value="">{{ __('Select Class') }}</option>
                                        @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ old('class_id') == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>

                                    <div class="nk-block-des text-danger">
                                        <p class="class_id_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Title -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="subject_id" class="form-label">{{ __('Subject') }}</label>
                                    <select name="subject_id" id="subject_id" class="form-control rounded-2" required>
                                        <option value="">{{ __('Select Subject') }}</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                                {{ $subject->title }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <div class="nk-block-des text-danger">
                                        <p class="subject_id_error error"></p>
                                    </div>
                                </div>
                            </div>


                            <!-- Topic Title -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="topic_title" class="form-label">{{ __('Topic Title') }}</label>
                                    <input type="text" 
                                        class="form-control" 
                                        id="topic_title" 
                                        name="topic_title" 
                                        required
                                        placeholder="{{ __('Enter Topic Title') }}" 
                                        value="{{ old('topic_title') }}">
                                    <div class="nk-block-des text-danger">
                                        <p class="topic_title_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Topic Description -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="topic_description" class="form-label">{{ __('Topic Description') }}</label>
                                    <textarea class="form-control" 
                                            id="topic_description" 
                                            name="topic_description" 
                                            rows="4" 
                                            required
                                            placeholder="{{ __('Enter Topic Description') }}">{{ old('topic_description') }}</textarea>
                                    <div class="nk-block-des text-danger">
                                        <p class="topic_description_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Topic Duration -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="topic_duration" class="form-label">{{ __('Topic Duration (in minute)(max 600)') }}</label>
                                    <input type="number"  class="form-control rounded-2" id="topic_duration" name="topic_duration" value="{{ old('topic_duration') }}" placeholder="{{ __('Enter minute') }}" max="600" required>
                                    <div class="nk-block-des text-danger">
                                        <p class="topic_duration_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Topic tag -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="topic_tags" class="form-label">{{ __('Topic Tags') }}</label>
                                        <select id="topic_tags" name="topic_tags[]" class="form-control rounded-2" multiple="multiple" required>
                                        </select>
                                    <div class="nk-block-des text-danger">
                                        <p class="topic_tags_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- topic image Upload -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="topic_image" class="form-label">{{ __('Upload Image') }}</label>
                                    <input type="file" class="form-control" id="topic_image" name="topic_image" required>
                                    <div class="nk-block-des text-danger">
                                        <p class="topic_image_error error">{{ $errors->first('topic_image') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="price_inr" class="form-label">{{__('Price INR') }}</label>
                                    <input type="number" step="0.01" class="form-control rounded-2" id="price_inr" name="price_inr"
                                        value="{{ old('price_inr') }}" placeholder="{{ __('Enter Price') }}" required>
                                    <div class="nk-block-des text-danger">
                                        <p class="error">{{ $errors->first('price_inr') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="price_usd" class="form-label">{{__('Price USD') }}</label>
                                    <input type="number" step="0.01" class="form-control rounded-2" id="price_usd" name="price_usd"
                                        value="{{ old('price_usd') }}" placeholder="{{ __('Enter Price USD') }}" required>
                                    <div class="nk-block-des text-danger">
                                        <p class="error">{{ $errors->first('price_usd') }}</p>
                                    </div>
                                </div>
                            </div>

                            
                            <!-- Live Class Date -->
                            <div class="booking-slot-wrapper">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-4">
                                            <label for="booking_slot_from_0" class="form-label">{{ __('Slot from') }}</label>
                                            <input id="booking_slot_from_0" name="booking_slots[0][from]" type="time" required
                                                class="form-control rounded-2 booking_slot_from"
                                                value="{{ old('booking_slots.0.from') }}">
                                            <div class="nk-block-des text-danger">
                                                <p class="booking_slot_from_error error"></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="mb-4">
                                            <label for="booking_slot_to_0" class="form-label">{{ __('Slot to') }}</label>
                                            <input id="booking_slot_to_0" name="booking_slots[0][to]" type="time" required
                                                class="form-control rounded-2 booking_slot_to"
                                                value="{{ old('booking_slots.0.to') }}">
                                            <div class="nk-block-des text-danger">
                                                <p class="booking_slot_to_error error"></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="add-slot-btn">
                                            <button type="button" id="addNewSlot" class="btn btn-primary btn-add">+ Add Slot</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Wrapper for dynamically added slots -->
                                <div id="new-slotWrapper" class="mt-3"></div>
                            </div>

                            
                            <!-- Meeting Method -->
                            <div class="col-lg-12">
                               <div class="nk-block-des text-danger">
                                            <p class="meeting_method_error error"></p>
                                </div>
                            </div>
                            

                            <!-- Submit -->
                            <div class="col-lg-12 d-flex justify-content-end mt-4">
                                <button type="submit" class="btn sg-btn-primary">{{ __('Submit') }}</button>
                                @include('backend.common.loading-btn', ['class' => 'btn sg-btn-primary'])
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('css_asset')
    <link rel="stylesheet" href="{{ static_asset('admin/css/dropzone.min.css') }}">
@endpush
@push('js_asset')
    <script src="{{ static_asset('admin/js/dropzone.min.js') }}"></script>
    <script src="{{ static_asset('admin/js/ai_writer.js') }}"></script>
@endpush
@push('js')
    <script src="{{ static_asset('admin/js/media.js') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    let slotIndex = 1; // start from 1 since 0 is already used



    // Add new slot
    document.getElementById("addNewSlot").addEventListener("click", function () {
        let wrapper = document.getElementById("new-slotWrapper");

        let newRow = document.createElement("div");
        newRow.classList.add("row", "g-3", "align-items-end", "slot-row", "mb-2");

        newRow.innerHTML = `
            <div class="col-lg-4">
                <div class="mb-4">
                    <label class="form-label">Slot from</label>
                    <input type="time" name="booking_slots[${slotIndex}][from]" required
                        class="form-control rounded-2 booking_slot_from">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="mb-4">
                    <label class="form-label">Slot to</label>
                    <input type="time" name="booking_slots[${slotIndex}][to]" required
                        class="form-control rounded-2 booking_slot_to">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="mb-4">
                    <button type="button" class="btn btn-danger remove-slot">Remove</button>
                </div>
            </div>
        `;

        wrapper.appendChild(newRow);
        slotIndex++;
    });

    // Remove slot dynamically
    document.getElementById("new-slotWrapper").addEventListener("click", function (e) {
        if (e.target.classList.contains("remove-slot")) {
            e.target.closest(".slot-row").remove();
        }
    });

        const form = document.getElementById("tution_classes");
        console.log('form is working');
    // Validate before form submit
    form.addEventListener("submit", function (e) {
        console.log('form submitted');
        let valid = true;

        // Get all slot from/to inputs
        const slotsFrom = form.querySelectorAll(".booking_slot_from");
        const slotsTo = form.querySelectorAll(".booking_slot_to");
        
        // Get topic duration in minutes
        const topicDuration = parseInt(document.getElementById("topic_duration").value);
        console.log('topicDuration', topicDuration);

        // Loop through slots
        for (let i = 0; i < slotsFrom.length; i++) {
            const from = slotsFrom[i].value;
            const to = slotsTo[i].value;

            if (!from || !to) continue; // skip empty inputs

            const fromDate = new Date(`1970-01-01T${from}:00`);
            const toDate = new Date(`1970-01-01T${to}:00`);

            const diffMinutes = (toDate - fromDate) / 60000; // difference in minutes

            console.log(`Slot ${i + 1}: diffMinutes = ${diffMinutes}`);

            // Condition 1: 'to' time must be greater than 'from' time
            if (toDate <= fromDate) {
                alert(`Slot ${i + 1}: "Slot to" must be greater than "Slot from"`);
                valid = false;
                break;
            }

            // Condition 2: time difference must exactly match topic duration
            if (diffMinutes !== topicDuration) {
                alert(`Slot ${i + 1}: Time difference must be exactly ${topicDuration} minutes`);
                valid = false;
                break;
            }
        }

        if (!valid) e.preventDefault(); // stop form submission
    });

});

/* topic tag */
 $(document).ready(function () {
    $('#topic_tags').select2({
        tags: true,
        tokenSeparators: [','],
        placeholder: "{{ __('Enter meta keywords') }}",
        width: '100%',
    });
});

</script>
@endpush
