@extends('backend.layouts.master')
@section('title', __('Edit Test'))

@section('content')
<section class="options">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="section-title">{{ __('Edit Test') }}</h3>
                <div class="bg-white redious-border p-20 p-sm-30">
                    <form action="{{ route('manage-test.update', $test->id) }}" method="POST" class="form" novalidate>
                        @csrf
                        @method('PUT')

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row gx-20 add-coupon">
                            
                            <!-- Test Name -->
                            <div class="col-lg-12 mb-4">
                                <label for="name" class="form-label">{{ __('Test Name') }}</label>
                                <input type="text" id="name" name="name" class="form-control rounded-2"
                                    placeholder="{{ __('Enter Test Name') }}" value="{{ old('name', $test->name) }}" required>
                                <span class="text-danger name_error"></span>
                            </div>

                            <!-- Description -->
                            <div class="col-lg-12 mb-4">
                                <label for="description" class="form-label">{{ __('Description') }}</label>
                                <textarea name="description" id="description" class="form-control rounded-2" rows="4" required>{{ old('description', $test->description) }}</textarea>
                                <span class="text-danger description_error"></span>
                            </div>
                            <div class="col-lg-6 mb-4">
                                <label for="category_id" class="form-label">{{ __('Category') }}</label>
                                <select name="category_id" id="category_id" class="form-select" required>
                                    <option value="">Select Category</option>
                                    @foreach($manageTestcategory as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Duration -->
                            <div class="col-lg-6 mb-4">
                                <label for="duration" class="form-label">{{ __('Duration (minutes)') }}</label>
                                <input type="number" id="duration" name="duration" class="form-control rounded-2"
                                    placeholder="{{ __('Enter Duration') }}" value="{{ old('duration', $test->duration) }}" required>
                                <span class="text-danger duration_error"></span>
                            </div>

                            <!-- Total Questions -->
                            <div class="col-lg-6 mb-4">
                                <label for="total_questions" class="form-label">{{ __('Total Questions') }}</label>
                                <input type="number" id="total_questions" name="total_questions" class="form-control rounded-2"
                                    placeholder="{{ __('Enter Total Questions') }}" value="{{ old('total_questions', $test->total_questions) }}" required>
                                <span class="text-danger total_questions_error"></span>
                            </div>

                            <!-- Total Sections -->
                            <div class="col-lg-6 mb-4">
                                <label for="total_sections" class="form-label">{{ __('Total Sections') }}</label>
                                <input type="number" id="total_sections" name="total_sections" class="form-control rounded-2"
                                    placeholder="{{ __('Enter Sections') }}" value="{{ old('total_sections', $test->total_sections) }}" required>
                                <span class="text-danger total_sections_error"></span>
                            </div>

                            <!-- Total Points -->
                            <div class="col-lg-6 mb-4">
                                <label for="total_points" class="form-label">{{ __('Total Points') }}</label>
                                <input type="number" id="total_points" name="total_points" class="form-control rounded-2"
                                    placeholder="{{ __('Enter Points') }}" value="{{ old('total_points', $test->total_points) }}" required>
                                <span class="text-danger total_points_error"></span>
                            </div>

                            <!-- Candidate Count -->
                            <div class="col-lg-6 mb-4">
                                <label for="candidate_count" class="form-label">{{ __('Candidate Count') }}</label>
                                <input type="number" id="candidate_count" name="candidate_count" class="form-control rounded-2"
                                    placeholder="{{ __('Enter Candidate Count') }}" value="{{ old('candidate_count', $test->candidate_count) }}" required>
                                <span class="text-danger candidate_count_error"></span>
                            </div>

                            <!-- Status -->
                            <div class="col-lg-6 mb-4">
                                <label for="status" class="form-label">{{ __('Status') }}</label>
                                <select name="status" id="status" class="form-control rounded-2" required>
                                    <option value="draft" {{ old('status', $test->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="published" {{ old('status', $test->status) == 'published' ? 'selected' : '' }}>Published</option>
                                    <option value="archived" {{ old('status', $test->status) == 'archived' ? 'selected' : '' }}>Archived</option>
                                </select>
                                <span class="text-danger status_error"></span>
                            </div>

                           

                            <!-- Is Active -->
                            <div class="col-lg-6 mb-4">
                                <label for="is_active" class="form-label">{{ __('Is Active?') }}</label>
                                <select name="is_active" id="is_active" class="form-control rounded-2" required>
                                    <option value="1" {{ old('is_active', $test->is_active) == 1 ? 'selected' : '' }}>Yes</option>
                                    <option value="0" {{ old('is_active', $test->is_active) == 0 ? 'selected' : '' }}>No</option>
                                </select>
                                <span class="text-danger is_active_error"></span>
                            </div>

                            <!-- Submit -->
                            <div class="col-lg-12 d-flex justify-content-end mt-4">
                                <button type="submit" class="btn sg-btn-primary">{{ __('Update') }}</button>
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
