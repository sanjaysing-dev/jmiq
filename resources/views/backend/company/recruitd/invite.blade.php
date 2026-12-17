<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Invite Candidates</title>
  <!-- Bootstrap CSS -->
   <link href="{{ static_asset('frontend/css/jsdelivr.bootstrap.min.css') }}" rel="stylesheet">


  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- SweetAlert2 -->
   <script src="{{ static_asset('frontend/js/jsdelivr.sweetalert2.js') }}"></script>
  <style>
    body {
      background: #f8f9fa;
    }
    .header-bar {
      background-color: #0d6efd;
      color: #fff;
      padding: 12px 20px;
      font-size: 18px;
      font-weight: 500;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .underline-input {
      border: none;
      border-bottom: 1px solid #ccc;
      border-radius: 0;
      box-shadow: none !important;
    }
    .underline-input:focus {
      border-color: #3f51b5;
      outline: none;
      box-shadow: none !important;
    }
    .trash-icon {
      color: #e74c3c;
      cursor: pointer;
      font-size: 18px;
    }
    .template-box {
      padding: 15px;
      margin-top: 10px;
      background-color: #fff;
    }
    .footer-btns {
      border-top: 1px solid #ddd;
      padding: 15px;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      background: #fff;
    }
    .upload-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 16px;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      font-size: 14px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
      transition: all 0.2s ease;
    }
    .upload-btn:hover {
      background: #f5f5f5;
    }
    .upload-btn i {
      font-size: 16px;
    }
    .add-email-btn {
      background: none;
      border: none;
      color: #555;
      font-size: 14px;
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      cursor: pointer;
      transition: color 0.2s ease;
    }
    .add-email-btn i {
      font-size: 16px;
    }
    .add-email-btn:hover {
      color: #000;
    }
  </style>
</head>
<body>

<div class="container-fluid bg-white shadow mt-3">
  <!-- Header -->
 <div class="header-bar">
    <span>Invite candidates for <strong>{{ $test->name ?? 'Test' }}</strong></span>
    <i class="fa-solid fa-xmark close-btn"></i>
</div>

  <!-- Form -->
  <form id="inviteForm" enctype="multipart/form-data" method="POST">
    @csrf
    <input type="hidden" id="test_id" name="test_id" value="{{ $test->id ?? 0 }}">

    <!-- Content -->
    <div class="row p-4">
      <!-- Left Column -->
      <div class="col-md-6 border-end pe-4">
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" id="sendEmail" checked>
          <label class="form-check-label" for="sendEmail">
            Send email notification
          </label>
        </div>

        <h6>Email addresses</h6>
        <div id="email-container">
          <div class="row g-2 align-items-center mb-2">
            <div class="col-6">
              <input type="email" name="emails[]" class="form-control underline-input" placeholder="Email">
            </div>
            <div class="col-5">
              <input type="text" name="names[]" class="form-control underline-input" placeholder="Name">
            </div>
            <div class="col-1 text-center">
              <i class="fa-solid fa-trash trash-icon" onclick="removeRow(this)"></i>
            </div>
          </div>
        </div>

        <small class="text-muted">1 valid email found.</small>

        <div class="d-flex gap-2 mt-3">
          <button type="button" class="add-email-btn" onclick="addEmailRow()">
            <i class="fa-solid fa-plus"></i> Add Email
          </button>

          <label for="csvFile" class="upload-btn">
            <i class="fa-solid fa-cloud-upload-alt"></i> Upload CSV File
          </label>
          <input type="file" id="csvFile" accept=".csv" style="display:none" onchange="handleFileUpload(this)">
        </div>
        <small class="d-block mt-2">Click <a href="#">here</a> to download the template.</small>
      </div>

      <!-- Right Column -->
      <div class="col-md-6 ps-4">
        <div class="mb-3">
          <label class="form-label">Subject*</label>
          <input type="text" name ="sub" class="form-control underline-input" placeholder="Subject">
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
          <small class="text-muted">This email is the last used customized template. Make changes if necessary.</small>
          <button class="btn btn-outline-primary btn-sm" type="button"><i class="fa-solid fa-rotate"></i> Reset to Default</button>
        </div>

        <div class="template-box">
          <h4 class="text-success fw-bold">do<span class="text-dark">select</span></h4>
          <div class="border p-3 mt-2">
            <p><strong>Hello {candidate_name},</strong></p>
            <p>Please read through the below instructions and attempt the test. We will get back to you post your assessment completion and review.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <div class="footer-btns">
      <button type="button" class="btn btn-outline-danger close-btn">Cancel</button>
      <button type="submit" id="submitBtn" class="btn btn-primary">
        <span id="btnText">Send Invitations</span>
        <span id="btnSpinner" class="spinner-border spinner-border-sm d-none"></span>
      </button>
    </div>
  </form>
</div>

<!-- Bootstrap + jQuery -->
<script src="{{ static_asset('frontend/js/jsdelivr.bootstrap.bundle.min.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<script>
  // Add new email row
  function addEmailRow() {
    const container = document.getElementById("email-container");
    const row = document.createElement("div");
    row.className = "row g-2 align-items-center mb-2";
    row.innerHTML = `
      <div class="col-6">
        <input type="email" name="emails[]" class="form-control underline-input" placeholder="Email">
      </div>
      <div class="col-5">
        <input type="text" name="names[]" class="form-control underline-input" placeholder="Full name">
      </div>
      <div class="col-1 text-center">
        <i class="fa-solid fa-trash trash-icon" onclick="removeRow(this)"></i>
      </div>
    `;
    container.appendChild(row);
  }

  // Remove row
  function removeRow(el) {
    const container = document.getElementById("email-container");
    if (container.children.length > 1) {
      el.closest(".row").remove();
    } else {
      Swal.fire("At least one email entry is required.");
    }
  }

  // Handle CSV upload
  function handleFileUpload(input) {
    if (input.files.length > 0) {
      Swal.fire("Selected file: " + input.files[0].name);
    }
  }

  // AJAX submit
  $(document).on('submit', '#inviteForm', function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    let testId = $('#test_id').val();

    $("#submitBtn").attr("disabled", true);
    $("#btnText").text("Sending...");
    $("#btnSpinner").removeClass("d-none");

    $.ajax({
      url: "/company/dotest/" + testId + "/storeInvitation",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function(res) {
        Swal.fire({
          icon: "success",
          title: "Invitations Sent!",
          text: "Candidates have been invited successfully.",
          timer: 2000,
          showConfirmButton: false
        }).then(() => {
          window.location.href = "/company/dotest/" + testId + "/problems?tab=candidates";
        });
      },
      error: function(err) {
        let msg = "Something went wrong!";

        if (err.responseJSON) {
          const res = err.responseJSON;

          if (res.errors) {
          const allErrors = Object.values(res.errors).flat();

          msg = allErrors.join('<br>');

          } 
          else if (res.message) {
            msg = res.message;
          }
        }

        Swal.fire({
          icon: "error",
          html: msg
        });
      },
      complete: function() {
        // Reset button
        $("#submitBtn").attr("disabled", false);
        $("#btnText").text("Send Invitations");
        $("#btnSpinner").addClass("d-none");
      }
    });
  });
</script>
<script>
    $(document).on('click', '.close-btn', function() {
         let testId = $('#test_id').val();

      window.location.href = "/company/dotest/" + testId + "/problems?tab=candidates";

    });
</script>
</body>
</html>
