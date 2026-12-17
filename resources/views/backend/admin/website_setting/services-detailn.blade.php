@extends('backend.layouts.master')
@section('title', __('hero_section_content'))
@section('content')
    <section class="oftions">
        <div class="container-fluid">
            <div class="row">
                
                <div class="col-xxl-9 col-lg-8 col-md-8">
                    <h3 class="section-title">{{ __('Services Detailn') }}</h3>
                    <div class="bg-white redious-border p-20 p-sm-30">
                        <form>
                        {{--    <div class="row">
                                <div class="col-lg-12">
                                    <input type="hidden" name="r" value="{{ url()->current() }}" class="r">
                                    <div class="mb-4">
                                        <label for="lang" class="form-label">{{__('language') }}</label>
                                        <select id="lang"
                                                class="form-select form-select-lg mb-3 with_search" name="lang">
                                            <option value="">{{__('select_language') }}</option>
                                            @foreach($languages as $language)
                                                <option
                                                    value="{{ $language->locale }}" {{ $lang == $language->locale ? 'selected' : '' }}>{{ $language->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="nk-block-des text-danger">
                                            <p class="lang_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>  --}}
                        </form>
                        <form action="{{ route('hero.section') }}" method="POST" class="form" enctype="multipart/form-data">
                            @csrf
                            <div class="row gx-20">
                                <input type="hidden" value="0" class="is_modal" name="is_modal">
                                <input type="hidden" value="{{ $lang }}" name="site_lang">
                                <!-- End Select Field without search -->
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_title" class="form-label">{{ __('Breadcumb Title') }}</label>
                                                <textarea class="template-body ai_description" name="breadcumb_title">{{ setting('breadcumb_title',$lang) }}</textarea>
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_title_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6 col-lg-6">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Button Name') }}</label>
                                        <input type="text" class="form-control rounded-2" id="button_name"
                                               placeholder="{{ __('Button Name') }}" name="button_name" value="{{ setting('button_name',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="col-6 col-lg-6">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Button Link') }}</label>
                                        <input type="text" class="form-control rounded-2" id="button_link"
                                               placeholder="{{ __('Button Link') }}" name="button_link" value="{{ setting('button_link',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                </div>
                                 </div>

                               
                               <div class="bg-white redious-border p-20 p-sm-30 mt-4">
                               <div class="row gx-20">
                                <div class="col-lg-12 input_file_div mb-3">
                                    
                                    <div class="mb-3">
                                        <label for="image1" class="form-label mb-1">{{ __('First Section Image') }}(240x240)</label>
                                        <label for="image1" class="file-upload-text">
                                            <p>1 File Choosen</p>
                                            <span class="file-btn">{{ __('choose_file') }}</span>
                                        </label>
                                        <input class="d-none file_picker" type="file" name="first_section_image" id="image1">
                                    </div>
                                    <div class="selected-files d-flex flex-wrap gap-20">
                                        <div class="selected-files-item">
                                            <img class="selected-img" src="{{  getFileLink('80x80',setting('first_section_image')) }}" alt="favicon">
                                        </div>
                                    </div>
                                </div>
                                
                                 
                                 
                                 
                                  
                                 <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_title" class="form-label">{{ __('First Section Title') }}</label>
                                                <textarea class="template-body ai_description" name="first_section_title">{{ setting('first_section_title',$lang) }}</textarea>
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_title_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_title" class="form-label">{{ __('First Section Content') }}</label>
                                                <textarea class="template-body ai_description" name="first_section_content">{{ setting('first_section_content',$lang) }}</textarea>
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_title_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-6 col-lg-6">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('First Section Button Name') }}</label>
                                        <input type="text" class="form-control rounded-2" id="first_section_button_name"
                                               placeholder="{{ __('Button Name') }}" name="first_section_button_name" value="{{ setting('first_section_button_name',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="col-6 col-lg-6">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('First Section Button Link') }}</label>
                                        <input type="text" class="form-control rounded-2" id="first_section_button_link"
                                               placeholder="{{ __('Button Link') }}" name="first_section_button_link" value="{{ setting('first_section_button_link',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_title" class="form-label">{{ __('First Section Content 2') }}</label>
                                                <textarea class="template-body ai_description" name="first_section_content2">{{ setting('first_section_content2',$lang) }}</textarea>
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_title_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12 input_file_div mb-3">
                                    <div class="mb-3">
                                        <label for="image2" class="form-label mb-1">{{ __('First Section Image 2') }}</label>
                                        <label for="image2" class="file-upload-text">
                                            <p>1 File Choosen</p>
                                            <span class="file-btn">{{ __('choose_file') }}</span>
                                        </label>
                                        <input class="d-none file_picker" type="file" name="first_section_image2" id="image2">
                                    </div>
                                    <div class="selected-files d-flex flex-wrap gap-20">
                                        <div class="selected-files-item">
                                            <img class="selected-img" src="{{  getFileLink('80x80',setting('first_section_image2')) }}" alt="favicon">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_title" class="form-label">{{ __('First Section Heading') }}</label>
                                                <textarea class="template-body ai_description" name="first_section_heading">{{ setting('first_section_heading',$lang) }}</textarea>
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_title_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-lg-12 input_file_div mb-3">
                                    <div class="mb-3">
                                        <label for="image3" class="form-label mb-1">{{ __('First Section Image 3') }}</label>
                                        <label for="image3" class="file-upload-text">
                                            <p>1 File Choosen</p>
                                            <span class="file-btn">{{ __('choose_file') }}</span>
                                        </label>
                                        <input class="d-none file_picker" type="file" name="first_section_image3" id="image3">
                                    </div>
                                    <div class="selected-files d-flex flex-wrap gap-20">
                                        <div class="selected-files-item">
                                            <img class="selected-img" src="{{  getFileLink('80x80',setting('first_section_image3')) }}" alt="favicon">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_title" class="form-label">{{ __('First Section Heading 2') }}</label>
                                                <textarea class="template-body ai_description" name="first_section_heading2">{{ setting('first_section_heading2',$lang) }}</textarea>
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_title_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-lg-12 input_file_div mb-3">
                                    <div class="mb-3">
                                        <label for="image4" class="form-label mb-1">{{ __('First Section Image 4') }}</label>
                                        <label for="image4" class="file-upload-text">
                                            <p>1 File Choosen</p>
                                            <span class="file-btn">{{ __('choose_file') }}</span>
                                        </label>
                                        <input class="d-none file_picker" type="file" name="first_section_image4" id="image4">
                                    </div>
                                    <div class="selected-files d-flex flex-wrap gap-20">
                                        <div class="selected-files-item">
                                            <img class="selected-img" src="{{  getFileLink('80x80',setting('first_section_image4')) }}" alt="favicon">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_title" class="form-label">{{ __('First Section Heading 3') }}</label>
                                                <textarea class="template-body ai_description" name="first_section_heading3">{{ setting('first_section_heading3',$lang) }}</textarea>
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_title_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-lg-12 input_file_div mb-3">
                                    <div class="mb-3">
                                        <label for="image5" class="form-label mb-1">{{ __('First Section Image 5') }}</label>
                                        <label for="image5" class="file-upload-text">
                                            <p>1 File Choosen</p>
                                            <span class="file-btn">{{ __('choose_file') }}</span>
                                        </label>
                                        <input class="d-none file_picker" type="file" name="first_section_image5" id="image5">
                                    </div>
                                    <div class="selected-files d-flex flex-wrap gap-20">
                                        <div class="selected-files-item">
                                            <img class="selected-img" src="{{  getFileLink('80x80',setting('first_section_image5')) }}" alt="favicon">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_title" class="form-label">{{ __('First Section Heading 4') }}</label>
                                                <textarea class="template-body ai_description" name="first_section_heading4">{{ setting('first_section_heading4',$lang) }}</textarea>
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_title_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                  <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('First Section Frequently Heading') }}</label>
                                        <input type="text" class="form-control rounded-2" id="first_section_frequently_heading"
                                               placeholder="{{ __('Button Link') }}" name="first_section_frequently_heading" value="{{ setting('first_section_frequently_heading',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('First Section Questions') }}</label>
                                        <input type="text" class="form-control rounded-2" id="first_section_questions"
                                               placeholder="{{ __('Button Link') }}" name="first_section_questions" value="{{ setting('first_section_questions',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_title" class="form-label">{{ __('First Section Answer') }}</label>
                                                <textarea class="template-body ai_description" name="first_section_answer">{{ setting('first_section_answer',$lang) }}</textarea>
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_title_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('First Section Questions 2') }}</label>
                                        <input type="text" class="form-control rounded-2" id="first_section_questions2"
                                               placeholder="{{ __('Button Link') }}" name="first_section_questions2" value="{{ setting('first_section_questions2',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_title" class="form-label">{{ __('First Section Answer 2') }}</label>
                                                <textarea class="template-body ai_description" name="first_section_answer2">{{ setting('first_section_answer2',$lang) }}</textarea>
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_title_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('First Section Questions 3') }}</label>
                                        <input type="text" class="form-control rounded-2" id="first_section_questions3"
                                               placeholder="{{ __('Button Link') }}" name="first_section_questions3" value="{{ setting('first_section_questions3',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_title" class="form-label">{{ __('First Section Answer 3') }}</label>
                                                <textarea class="template-body ai_description" name="first_section_answer3">{{ setting('first_section_answer3',$lang) }}</textarea>
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_title_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                </div>
                                </div>
                                
                                
                                 <div class="bg-white redious-border p-20 p-sm-30 mt-4">
                               <div class="row gx-20">
                                   
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section Heading') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_heading"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_heading" value="{{ setting('second_section_heading',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section Title') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_title"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_title" value="{{ setting('second_section_title',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section SubTitle') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_subtitle"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_subtitle" value="{{ setting('second_section_subtitle',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section Title 2') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_title2"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_title2" value="{{ setting('second_section_title2',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section SubTitle 2') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_subtitle2"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_subtitle2" value="{{ setting('second_section_subtitle2',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section Title 3') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_title3"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_title3" value="{{ setting('second_section_title3',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section SubTitle 3') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_subtitle3"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_subtitle3" value="{{ setting('second_section_subtitle3',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section Title 4') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_title4"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_title4" value="{{ setting('second_section_title4',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section SubTitle 4') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_subtitle4"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_subtitle4" value="{{ setting('second_section_subtitle4',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section Title 5') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_title5"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_title5" value="{{ setting('second_section_title5',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section SubTitle 5') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_subtitle5"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_subtitle5" value="{{ setting('second_section_subtitle5',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section Title 6') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_title6"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_title6" value="{{ setting('second_section_title6',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section SubTitle 6') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_subtitle6"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_subtitle6" value="{{ setting('second_section_subtitle6',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section Title 7') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_title7"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_title7" value="{{ setting('second_section_title7',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section SubTitle 7') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_subtitle7"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_subtitle7" value="{{ setting('second_section_subtitle7',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section Title 8') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_title8"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_title8" value="{{ setting('second_section_title8',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section SubTitle 8') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_subtitle8"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_subtitle8" value="{{ setting('second_section_subtitle8',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section Title 9') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_title9"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_title9" value="{{ setting('second_section_title9',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section SubTitle 9') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_subtitle9"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_subtitle9" value="{{ setting('second_section_subtitle9',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                 <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section Button Name') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_button_name"
                                               placeholder="{{ __('Second Section Button Name') }}" name="second_section_button_name" value="{{ setting('second_section_button_name',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-lg-12">
                                    <div class="mb-4">
                                        <label for="hero_subtitle" class="form-label">{{ __('Second Section Button Link') }}</label>
                                        <input type="text" class="form-control rounded-2" id="second_section_button_link"
                                               placeholder="{{ __('Second Section Title') }}" name="second_section_button_link" value="{{ setting('second_section_button_link',$lang) }}">
                                        <div class="nk-block-des text-danger">
                                            <p class="hero_subtitle_error error">{{ $errors->first('lang') }}</p>
                                        </div>
                                    </div>
                                </div>
                              

                                <div class="d-flex justify-content-start align-items-center mt-30">
                                    <button type="submit" class="btn sg-btn-primary">{{ __('update') }}</button>
                                    @include('backend.common.loading-btn',['class' => 'btn sg-btn-primary'])
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('backend.common.gallery-modal')
@endsection
@push('js')
    <script src="{{ static_asset('admin/js/media.js') }}"></script>
    <script src="{{ static_asset('admin/js/ai_writer.js') }}"></script>
    <script>
        $('.ai_description').summernote({
            height: 210
        });
    </script>
@endpush
@push('css_asset')
    <link rel="stylesheet" href="{{ static_asset('admin/css/dropzone.min.css') }}">
@endpush
@push('js_asset')
    <!--====== media.js ======-->
    <script src="{{ static_asset('admin/js/dropzone.min.js') }}"></script>
   
@endpush

