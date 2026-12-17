@extends('backend.layouts.master')
@section('title', __('Skill Discussion'))
@section('content')
    <section class="oftions">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-top d-flex justify-content-between align-items-center">
                        <h3 class="section-title">{{__('Language Training Documents') }}</h3>
                    
                    </div>
                    <div class="bg-white redious-border p-20 p-sm-30 pt-sm-30">
                        <div class="row">
                            <div class="col-lg-12">
                                <!-- Document Upload -->
                                <div class="col-lg-6">
                                    <form  action="{{ route('language-training-documents.store') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="mb-4">
                                            <label for="document" class="form-label">{{ __('Upload Document') }}</label>
                                            <input type="file" class="form-control" id="document" name="document" required>
                                            <div class="nk-block-des text-danger">
                                                <p class="error">{{ $errors->first('document') }}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex justify-content-end align-items-center mt-30">
                                            <button type="submit" class="btn sg-btn-primary">{{__('Upload') }}</button>
                                            @include('backend.common.loading-btn',['class' => 'btn sg-btn-primary'])
                                        </div>
                                    </form>
                                    
                                    @if($documents && $documents->count() > 0)
                                        <div class="col-lg-12 mt-4">
                                            <h5>{{ __('Uploaded Documents') }}</h5>
                                            <div class="list-group">
                                                @foreach($documents as $doc)
                                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                                        <span>{{ $doc->title ?? 'Untitled' }}</span>

                                                        <div class="d-flex gap-2">
                                                            <!-- View button -->
                                                            <a href="{{ asset($doc->documents) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                {{ __('View') }}
                                                            </a>

                                                            <!-- Delete button -->
                                                            <form action="{{ route('language-training-documents.destroy', $doc->id) }}" method="POST" 
                                                                onsubmit="return confirm('{{ __('Are you sure you want to delete this document?') }}')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                                    {{ __('Delete') }}
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                </div>
                                <!-- End Document Upload -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

