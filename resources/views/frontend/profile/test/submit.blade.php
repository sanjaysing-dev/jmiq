<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Feedback Form</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { background-color: #f5f7fa; font-family: Arial, sans-serif; }
    .feedback-container { background-color: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); margin-top: 50px; }
    .question-title { font-weight: 500; margin-bottom: 10px; font-size: 16px; }
    .rating { display: flex; flex-wrap: wrap; gap: 32px; margin-bottom: 20px; }
    .rating input[type="radio"] { display: none; }
    .rating label { display: inline-block; width: 40px; height: 40px; background-color: #fff; border: 2px solid #ccc; border-radius: 50%; text-align: center; line-height: 36px; font-size: 16px; color: #333; cursor: pointer; transition: 0.3s; }
    .rating input[type="radio"]:checked + label { background-color: #274398; color: white; border-color: #274398; }
    .rating label:hover { border-color: #274398; }
    .textarea { width: 100%; height: 100px; border: 1px solid #ced4da; border-radius: 8px; padding: 10px; font-size: 1rem; resize: vertical; }
    .submit-btn { background-color: #007bff; color: white; font-size: 1rem; border: none; padding: 12px 20px; border-radius: 6px; cursor: pointer; width: 100%; }
    .submit-btn:hover { background-color: #0056b3; }
    .label-text { font-size: 14px; color: #666; margin-top: -10px; margin-bottom: 20px; }
    .feedback-section { display: flex; align-items: center; margin-top: 30px; }
    .feedback-text { font-size: 14px; color: #777; margin-right: 15px; }
    .line { flex-grow: 1; height: 1px; background-color: #ccc; margin-left: 10px; }
    p.info { font-size: 14px; }
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="feedback-container col-md-12">
      <div class="row">
        <div class="col-md-4">
          <img src="{{ get_media('testimg/feedback.png') }}" class="feedback img-fluid" alt="feedback">
        </div>
        <div class="col-md-8">
          <h4 class="mb-4">Woot! You've completed this assessment.</h4>
          <p class="info">We've notified team Pudvi Investment Solutions (P) Ltd about this. If you have any queries regarding this, please get in touch with your point of contact.</p>
          <div class="feedback-section">
            <div class="feedback-text">SOME FEEDBACK?</div>
          </div>

          <!-- ✅ Feedback Form -->
          <form id="feedbackForm">
            @csrf
            <input type="hidden" name="test_id" value="{{ $testId ?? '' }}">
            <input type="hidden" name="user_id" value="{{ auth()->id() ?? '' }}">

            <!-- Question 1 -->
            <div class="mb-3 mt-5">
              <label class="question-title">Please rate your overall assessment experience on DoSelect:</label>
              <div class="rating">
                @for ($i = 1; $i <= 10; $i++)
                  <input type="radio" id="q1-{{ $i }}" name="q1" value="{{ $i }}">
                  <label for="q1-{{ $i }}">{{ $i }}</label>
                @endfor
              </div>
              <div class="label-text d-flex justify-content-between">
                <span>Poor</span><span>Awesome</span>
              </div>
            </div>

            <!-- Question 2 -->
            <div class="mb-3">
              <label class="question-title">How easy was it to understand the problems?</label>
              <div class="rating">
                @for ($i = 1; $i <= 10; $i++)
                  <input type="radio" id="q2-{{ $i }}" name="q2" value="{{ $i }}">
                  <label for="q2-{{ $i }}">{{ $i }}</label>
                @endfor
              </div>
              <div class="label-text d-flex justify-content-between">
                <span>Very confusing</span><span>Easy</span>
              </div>
            </div>

            <!-- Question 3 -->
            <div class="mb-3">
              <label class="question-title">Would you recommend DoSelect to a friend?</label>
              <div class="rating">
                @for ($i = 1; $i <= 10; $i++)
                  <input type="radio" id="q3-{{ $i }}" name="q3" value="{{ $i }}">
                  <label for="q3-{{ $i }}">{{ $i }}</label>
                @endfor
              </div>
              <div class="label-text d-flex justify-content-between">
                <span>Very unlikely</span><span>Of course!</span>
              </div>
            </div>

            <!-- Additional Feedback -->
            <div class="mb-4">
              <label class="question-title">Is there something that you'd like to tell us?</label>
              <textarea class="textarea" name="comments" placeholder="Please enter a few words..."></textarea>
            </div>

            <button type="submit" class="submit-btn">Submit Feedback</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("feedbackForm");

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(form);
    const testId = document.querySelector('input[name="test_id"]').value;

    console.log([...formData.entries()]); // ✅ Debug: check values

    fetch(`/test/${testId}/store`, {
      method: "POST",
      headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" },
      body: formData
    })
    .then(async (res) => {
      if (!res.ok) {
        const text = await res.text();
        console.error("Server Error:", text);
        Swal.fire("Error", "Something went wrong while submitting feedback!", "error");
        return;
      }

      Swal.fire({
        icon: "success",
        title: "Thank you!",
        text: "Your feedback has been submitted successfully.",
        confirmButtonText: "OK"
      }).then(() => {
        window.location.href = "{{ url('/') }}";
      });
    })
    .catch((err) => {
      console.error(err);
      Swal.fire("Error", "Network issue while submitting feedback.", "error");
    });
  });
});
</script>

</body>
</html>
