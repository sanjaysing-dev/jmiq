@extends('backend.layouts.master')
@section('title', __('Edit Tution Class'))
@section('content')
<section class="oftions">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Edit Tution Class') }}</h3>
                <div class="bg-white redious-border p-20 p-sm-30">
                    <form action="{{ route('lecture.update', $tutionClass->id) }}" method="POST" class="form" id="tution_classes" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row gx-20 add-coupon">

                            <!-- Class Dropdown -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="class_id" class="form-label">{{ __('Class') }}</label>
                                    <select name="class_id" id="class_id" class="form-control rounded-2" required>
                                        <option value="">{{ __('Select Class') }}</option>
                                        @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ old('class_id', $tutionClass->class_id) == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                    <div class="nk-block-des text-danger">
                                        <p class="class_id_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Subject Dropdown -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="subject_id" class="form-label">{{ __('Subject') }}</label>
                                    <select name="subject_id" id="subject_id" class="form-control rounded-2" required>
                                        <option value="">{{ __('Select Subject') }}</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}" {{ old('subject_id', $tutionClass->subject_id) == $subject->id ? 'selected' : '' }}>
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
                                    <input type="text" class="form-control rounded-2" id="topic_title" name="topic_title" required
                                        value="{{ old('topic_title', $tutionClass->topic_title) }}">
                                    <div class="nk-block-des text-danger">
                                        <p class="topic_title_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Topic Description -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="topic_description" class="form-label">{{ __('Topic Description') }}</label>
                                    <textarea class="form-control" id="topic_description" name="topic_description" rows="4" required>{{ old('topic_description', $tutionClass->topic_description) }}</textarea>
                                    <div class="nk-block-des text-danger">
                                        <p class="topic_description_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Topic Duration -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="topic_duration" class="form-label">{{ __('Topic Duration (in minute)(max 600)') }}</label>
                                    <input type="number" class="form-control rounded-2" id="topic_duration" name="topic_duration"
                                        value="{{ old('topic_duration', $tutionClass->topic_duration) }}" max="600" required>
                                    <div class="nk-block-des text-danger">
                                        <p class="topic_duration_error error"></p>
                                    </div>
                                </div>
                            </div>

                             <!-- Topic tag -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="topic_tags" class="form-label">{{ __('Topic Tags') }}</label>
                                    <select id="topic_tags" name="topic_tags[]" class="form-control rounded-2" multiple="multiple">
                                        @php
                                            // Ensure topic_tags is always an array
                                            $tags = $tutionClass->topic_tags;

                                            if (is_string($tags)) {
                                                $tags = json_decode($tags, true);
                                            }

                                            $tags = is_array($tags) ? $tags : [];
                                        @endphp

                                        @foreach($tags as $tag)
                                            <option value="{{ $tag }}" selected>{{ $tag }}</option>
                                        @endforeach
                                    </select>

                                    <div class="nk-block-des text-danger">
                                        <p class="topic_tags_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Topic Image Upload -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="topic_image" class="form-label">{{ __('Topic Image') }}</label>
                                    <input type="file" class="form-control rounded-2" id="topic_image" name="topic_image" accept="image/*">

                                    @if(!empty($tutionClass->topic_image))
                                        <div class="mt-3" id="existing-image">
                                            <p class="mb-1 text-muted">Current Image:</p>
                                            <img src="{{ asset('public/'.$tutionClass->topic_image) }}" alt="Topic Image" class="img-thumbnail" width="180" id="preview-existing">
                                        </div>
                                    @endif

                                    <div class="mt-3" id="preview-container" style="display:none;">
                                        <p class="mb-1 text-muted">New Image Preview:</p>
                                        <img id="preview-image" src="#" alt="Preview" class="img-thumbnail" width="180">
                                    </div>

                                    <div class="nk-block-des text-danger">
                                        <p class="topic_image_error error">{{ $errors->first('topic_image') }}</p>
                                    </div>
                                </div>
                            </div>



                            <!-- Price INR & USD -->
                            <div class="col-lg-6">
                                <div class="mb-4">
                                    <label for="price_inr" class="form-label">{{__('Price INR')}}</label>
                                    <input type="number" step="0.01" class="form-control rounded-2" id="price_inr" name="price_inr"
                                        value="{{ old('price_inr', $tutionClass->price_inr) }}" required>
                                    <div class="nk-block-des text-danger">
                                        <p class="price_inr_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="mb-4">
                                    <label for="price_usd" class="form-label">{{__('Price USD')}}</label>
                                    <input type="number" step="0.01" class="form-control rounded-2" id="price_usd" name="price_usd"
                                        value="{{ old('price_usd', $tutionClass->price_usd) }}" required>
                                    <div class="nk-block-des text-danger">
                                        <p class="price_usd_error error"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Booking Slots -->
                            <div class="col-lg-12">
                                <label class="form-label">{{ __('Booking Slots') }}</label>
                                @php
                                    $slots = old('booking_slots', json_decode($tutionClass->booking_slots, true) ?? []);
                                @endphp
                                <div id="slotWrapper">
                                    @foreach ($slots as $index => $slot)
                                        <div class="row g-3 align-items-end slot-row mb-2">
                                            <div class="col-lg-4">
                                                <label class="form-label">Slot from</label>
                                                <input type="time" name="booking_slots[{{ $index }}][from]" required
                                                    value="{{ $slot['from'] ?? '' }}"
                                                    class="form-control rounded-2 booking_slot_from">
                                            </div>
                                            <div class="col-lg-4">
                                                <label class="form-label">Slot to</label>
                                                <input type="time" name="booking_slots[{{ $index }}][to]" required
                                                    value="{{ $slot['to'] ?? '' }}"
                                                    class="form-control rounded-2 booking_slot_to">
                                            </div>
                                            @if($index > 0)
                                            <div class="col-lg-4">
                                                <button type="button" class="btn btn-danger remove-slot mt-4">Remove</button>
                                            </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                
                                <div id="new-slotWrapper" class="mt-3"></div>
                                
                                <div class="mt-3">
                                    <button type="button" id="addNewSlot" class="btn btn-primary btn-add">+ Add Slot</button>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="col-lg-12 d-flex justify-content-end mt-4">
                                <button type="submit" class="btn sg-btn-primary">{{ __('Update Class') }}</button>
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

@push('js')
<script src="{{ static_asset('admin/js/media.js') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    let slotIndex = {{ !empty($slots) ? count($slots) : 1 }};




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

    form.addEventListener("submit", function (e) { console.log('form submitted');
        let valid = true;
        const slotsFrom = form.querySelectorAll(".booking_slot_from");
        const slotsTo = form.querySelectorAll(".booking_slot_to");

        for (let i = 0; i < slotsFrom.length; i++) {
            const from = slotsFrom[i].value;
            const to = slotsTo[i].value;

            if (!from || !to) continue; // skip empty inputs

            const fromDate = new Date(`1970-01-01T${from}:00`);
            const toDate = new Date(`1970-01-01T${to}:00`);

            const diffMinutes = (toDate - fromDate) / 60000; // difference in minutes

            if (diffMinutes < 30) {
                alert(`Slot ${i + 1} "Slot to" must be at least 30 minutes after "Slot from"`);
                valid = false;
                break;
            }
        }

        if (!valid) e.preventDefault(); // prevent form submission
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
