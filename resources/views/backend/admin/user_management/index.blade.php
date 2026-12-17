@extends('backend.layouts.master')
@section('title', __('User Management'))
@section('content')

@push('js')
<script>
    @if(session('success'))
        toastr.success("{{ session('success') }}");
    @endif
    @if(session('error'))
        toastr.error("{{ session('error') }}");
    @endif
</script>
@endpush

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h3 class="section-title">{{ __('User Management') }}</h3>
            <div class="bg-white redious-border p-20 p-sm-30">
                <h4>Verify User Email</h4><br>

                <div class="row gx-20">
                    <div class="col-lg-6">
                        <div class="mb-4">
                            <label for="user_email" class="form-label">{{ __('Enter user email') }}</label>
                            <input type="text" class="form-control rounded-2" id="user_email" placeholder="Enter User Email" required>

                            <div class="d-flex align-items-center mt-2">
                                <button type="button" class="btn sg-btn-primary check-status">{{ __('Check Status') }}</button>
                            </div>

                            <div class="user-details mt-4" style="display:none">
                                <h5>User Details</h5><br>
                                <p><strong>User:</strong> <span class="user-name"></span></p>
                                <p><strong>Email:</strong> <span class="user-email"></span></p>
                                <p><strong>Email Verified:</strong> <span class="email-verified"></span></p>

                                <form class="verify-form mt-2" method="POST" action="{{ route('user.email-verify') }}">
                                    @csrf
                                    <input type="hidden" name="user_id" class="user-id">
                                    <button type="submit" class="btn sg-btn-primary">{{ __('Verify') }}</button>
                                </form>
                                <form class="unverify-form mt-2" method="POST" action="{{ route('user.email-unverify') }}">
                                    @csrf
                                    <input type="hidden" name="user_id" class="user-id">
                                    <button type="submit" class="btn btn-warning">{{ __('Unverify') }}</button>
                                </form>
                            </div>

                            <div class="no-user text-danger mt-3" style="display:none;">
                                <strong>User not found.</strong>
                            </div>
                        </div>
                    </div>
                </div>
           
            
            <!-- password update -->
             <hr class="my-5">

            <h4>Update User Password</h4><br>
            <form id="update-password-form" method="POST" action="{{ route('user.update-password') }}">
                @csrf
                <div class="mb-3">
                    <label for="update_email" class="form-label">{{ __('Enter User Email') }}</label>
                    <input type="email" class="form-control" id="update_email" name="email" required placeholder="User Email">
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label">{{ __('New Password') }}</label>
                    <input type="password" class="form-control" id="new_password" name="password" required placeholder="New Password">
                </div>

                <div class="mb-3">
                    <label for="confirm_password" class="form-label">{{ __('Confirm Password') }}</label>
                    <input type="password" class="form-control" id="confirm_password" name="password_confirmation" required placeholder="Confirm Password">
                </div>

                <button type="submit" class="btn btn-primary">{{ __('Update Password') }}</button>
            </form>
            <!-- password end -->
        </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
    $(document).on("click", ".check-status", function () {
        let email = $("#user_email").val().trim();
        if (!email) {
            alert("Please enter an email");
            return;
        }

        $.ajax({
            type: "GET",
            url: "{{ route('user.email-verify-status') }}",
            data: { email: email },
            success: function (response) {
                if (response.status === 'success') {
                    $(".user-details").show();
                    $(".no-user").hide();
                    $(".user-name").text(response.user.first_name + ' ' + response.user.last_name);
                    $(".user-email").text(response.user.email);
                    $(".email-verified").text(response.user.email_verified_at ? response.user.email_verified_at : 'NO');
                    $(".user-id").val(response.user.id);

                    if (response.user.email_verified_at) {
                        $(".verify-form").hide();
                        $(".unverify-form").show();
                    } else {
                        $(".unverify-form").hide();
                        $(".verify-form").show();
                    }
                } else {
                    $(".user-details").hide();
                    $(".no-user").show();
                }
            },
            error: function () {
                $(".user-details").hide();
                $(".no-user").show();
            }
        });
    });

$(document).on("submit", "#update-password-form", function(e) {
    let password = $("#new_password").val().trim();
    let confirmPassword = $("#confirm_password").val().trim();

    if (password !== confirmPassword) {
        e.preventDefault(); 
        alert("Passwords do not match!");
    }
});

</script>
@endpush
