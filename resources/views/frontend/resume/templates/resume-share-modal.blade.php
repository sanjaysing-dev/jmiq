
<div class="modal fade" id="companyFormModal" tabindex="-1" aria-labelledby="companyFormModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Fill Company details') }}</h5>
            </div>
            <div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                <form id="resumeForm" method="POST" action="{{route('submit-company-details')}}" class="user-form p-0"
                        enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="first_name">{{__('Company name') }}</label>
                            <input type="text" class="form-control" name="company_name" id="company_name"
                                    placeholder="{{__('Company name') }}"
                                    value="{{ old('company_name') }}" required>
                            @if ($errors->has('company_name'))
                                <div class="nk-block-des text-danger">
                                    <p>{{ $errors->first('company_name') }}</p>
                                </div>
                            @endif
                        </div>


                        <div class="col-sm-6">
                            <label for="phone">{{__('phone') }}</label>
                            <input type="tel" 
                                    class="form-control" 
                                    name="phone"
                                    id="phone"
                                    value="{{ old('phone')}}" 
                                    placeholder="{{ __('Phone') }}"
                                    maxlength="12"
                                    pattern="[0-9]{1,12}"
                                    required 
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,12)">
                            @if ($errors->has('phone'))
                                <div class="nk-block-des text-danger">
                                    <p>{{ $errors->first('phone') }}</p>
                                </div>
                            @endif
                        </div>
                        <div class="col-sm-6">
                            <label for="email">{{__('email') }}</label>
                            <input type="email" class="form-control" name="email" id="email"
                                    placeholder="{{__('Email') }}"
                                    value="{{ old('email') }}" required>
                            @if ($errors->has('email'))
                                <div class="nk-block-des text-danger">
                                    <p>{{ $errors->first('email') }}</p>
                                </div>
                            @endif
                        </div>                            
                        <div class="col-sm-6">
                            <label for="email">{{__('website') }}</label>
                                    <input type="url" 
                                            class="form-control website-url" 
                                            name="website" 
                                            id="website"
                                            placeholder="{{ __('Website') }}"
                                            value="{{ old('website') }}" 
                                            required
                                            pattern="https?://.+">
                            @if ($errors->has('website'))
                                <div class="nk-block-des text-danger">
                                    <p>{{ $errors->first('website') }}</p>
                                </div>
                            @endif
                        </div>                            
                    </div>

                    <div class="col-12 m-t-10 text-align-center text-align-md-end">
                        <button id="_enterDetails" data-url="" class="template-btn w-auto d-inline-block"
                                type="submit">{{__('Submit') }}
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function () {
    // Ensure only one submit handler
    $('#resumeForm').off('submit').on('submit', function (e) {
        e.preventDefault(); 

        var formData = new FormData(this);

        $.ajax({
            url: "{{ route('submit-company-details') }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                Swal.fire({
                    title: "Success!",
                    text: response.message,
                    icon: "success"
                }).then(() => {
                    // Hide modal, reset form, reload page
                    $('#companyFormModal').modal('hide');
                    $('#resumeForm')[0].reset();
                    location.reload();
                });
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    let message = '';
                    $.each(errors, function (key, val) {
                        message += val + '\n';
                    });
                    Swal.fire("Validation Error", message, "error");
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    Swal.fire("Error", xhr.responseJSON.message, "error");
                } else {
                    Swal.fire("Error", "An error occurred. Please try again.", "error");
                }
            }
        });

        return false; // Extra safety
    });
});
</script>