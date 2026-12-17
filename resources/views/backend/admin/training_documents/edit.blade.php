@extends('backend.layouts.master')
@section('title', __('Edit Skill FAQ'))
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h3 class="section-title">{{ __('Edit Skill FAQ') }}</h3>
            <div class="bg-white redious-border p-20 p-sm-30">
                <form class="form" action="{{ route('skill-documents.update', $documents->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row gx-20">
                        <div class="col-lg-12">                            
                            <div class="mb-4">
                                <label for="title" class="form-label">{{__('Documents') }}</label>
                                <input type="text" class="form-control rounded-2" id="title" name="title"
                                       value="{{ old('question', $documents->title) }}"  placeholder="{{ __('Enter Title') }}" required>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('title') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Short Description -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="description" class="form-label">{{ __('description') }}</label>
                                    <textarea class="form-control" id="description" name="description"
                                            placeholder="{{ __('Enter short description') }}">{{ old('description', $documents->description) }}</textarea>
                                </div>
                                <div class="nk-block-des text-danger">
                                    <p class="error">{{ $errors->first('description') }}</p>
                                </div>
                            </div>
                        <!-- End Short Description -->

                         <!-- Skill Field (multi-select) -->
                            <div class="col-lg-12">
                                <div class="multi-select-v2 mb-4">
                                    <label for="skill_id" class="form-label">{{ __('Skill') }}</label>
                                    <select id="skill_id" name="skill_id[]" multiple
                                            class="form-select with_search" aria-label="{{ __('Select Skill') }}">
                                        @php
                                            // Decode JSON from database
                                            $dbSkills = $documents->skill_id ? json_decode($documents->skill_id, true) : [];
                                            
                                            // Use old input if exists, otherwise fallback to decoded DB skills
                                            $selectedSkills = old('skill_id', $dbSkills);

                                            // Ensure it's always an array
                                            if (!is_array($selectedSkills)) {
                                                $selectedSkills = [$selectedSkills];
                                            }
                                        @endphp

                                        @foreach ($skills as $skill)
                                            <option value="{{ $skill->id }}"
                                                {{ in_array($skill->id, $selectedSkills) ? 'selected' : '' }}>
                                                {{ $skill->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="nk-block-des text-danger">
                                        <p class="error">{{ $errors->first('skill_id') }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Skill End -->
                            
                            <!-- Document Upload -->
                            <div class="col-lg-12">
                                <div class="mb-4">
                                    <label for="document" class="form-label">{{ __('Upload Document') }}</label>
                                    <input type="file" class="form-control" id="document" name="document" required>

                                    {{-- Show existing document if available --}}
                                    @if(!empty($documents->documents))
                                        <div class="mt-2">
                                            <strong>{{ __('Current Document:') }}</strong>
                                            <a href="{{ asset($documents->documents) }}" target="_blank" class="btn btn-sm btn-primary">
                                                View Document
                                            </a>
                                        </div>
                                    @endif

                                    <div class="nk-block-des text-danger">
                                        <p class="error">{{ $errors->first('document') }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- End Document Upload -->


                        
                    </div>

                    <div class="d-flex justify-content-end align-items-center mt-30">
                        <a href="{{ route('skill-discussion.index') }}" class="btn btn-secondary" style="margin-right:5px">
                            {{__('Back') }}</a>
                        <button type="submit" class="btn sg-btn-primary">{{__('Update') }}</button>
                        @include('backend.common.loading-btn',['class' => 'btn sg-btn-primary'])
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('css_asset')
    <link rel="stylesheet" href="{{ static_asset('admin/css/summernote.min.css') }}">
@endpush
@push('js')
<script src="{{ static_asset('admin/js/ai_writer.js') }}"></script>
<script src="{{ static_asset('admin/js/summernote.min.js') }}"></script>

    <script>
        $('.ai_description').summernote({
            height: 210
        });
    </script>
    <script>
        $(document).ready(function () {
            $('#category').select2({
                placeholder: "{{ __('Select Category') }}",
                allowClear: true
            });
            
        });
    </script>
@endpush