@extends('frontend.layouts.master')

@section('title', __('Take Test'))

@section('content')
<section class="test-section py-5 bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
          <div class="card-body p-5">
            <h3 class="fw-bold text-center mb-3 text-primary">{{ $test->title }}</h3>
            <p class="text-center text-muted mb-4">{{ $test->description }}</p>
            <hr class="mb-4">

            <form id="testForm" action="{{ route('frontend.tests.submit', [$student->id, $test->id]) }}" method="POST">
              @csrf
              <input type="hidden" name="month_year" value="{{ $monthYear }}">

              @if($test->questions->isEmpty())
                <p class="text-center text-muted">No questions found for this test.</p>
              @else
                @foreach($test->questions as $question)
                  <div class="question-block mb-4 p-4 rounded-4 bg-white shadow-sm">
                    <label class="fw-semibold d-block mb-3 fs-5 text-dark">
                      {{ $loop->iteration }}. {{ $question->question_text }}
                    </label>

                    <div class="star-group" data-question="{{ $question->id }}">
                      @for($i = 1; $i <= 5; $i++)
                        <span class="star" data-value="{{ $i }}"></span>
                      @endfor
                      <input type="hidden" name="answers[{{ $question->id }}]" id="answer-{{ $question->id }}" required>
                    </div>
                  </div>
                @endforeach

                <div class="text-center mt-5">
                  <button type="submit" class="btn btn-lg btn-primary px-5 py-2 rounded-pill shadow">
                    Submit Test
                  </button>
                </div>
              @endif
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ============================= STYLES ============================= --}}
<style>
  body {
    background-color: #f8fafc;
  }

  .question-block {
    border: 1px solid #eee;
    border-radius: 12px;
    transition: all 0.3s ease;
  }

  .question-block:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
  }

  /* ⭐ Star Group Styling */
  .star-group {
    display: flex;
    gap: 8px;
    font-size: 42px;
    cursor: pointer;
    user-select: none;
    line-height: 1;
  }

  .star {
    display: inline-block;
    transition: transform 0.2s ease, color 0.2s ease;
    color: #ccc;
  }

  .star::before {
    content: "\2606"; /* ☆ empty star */
  }

  .star:hover {
    transform: scale(1.2);
  }

  .star.filled {
    color: #ffc107;
  }

  .star.filled::before {
    content: "\2605"; /* ★ filled star */
  }

  /* ⚠️ Unanswered question highlight */
  .star-group.border-danger {
    box-shadow: 0 0 10px rgba(255, 0, 0, 0.4);
  }
</style>

{{-- ============================= SCRIPT ============================= --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
  // ⭐ Star rating logic
  document.querySelectorAll('.star-group').forEach(group => {
    const stars = group.querySelectorAll('.star');
    const input = group.querySelector('input[type="hidden"]');

    function fillStars(rating) {
      stars.forEach((star, i) => {
        if (i < rating) {
          star.classList.add('filled');
        } else {
          star.classList.remove('filled');
        }
      });
    }

    fillStars(0);

    stars.forEach((star, index) => {
      star.addEventListener('mouseenter', () => fillStars(index + 1));

      group.addEventListener('mouseleave', () => {
        const selected = parseInt(input.value) || 0;
        fillStars(selected);
      });

      star.addEventListener('click', () => {
        const newRating = index + 1;
        input.value = newRating;
        fillStars(newRating);
      });
    });
  });

  // ✅ Validation before submit: require at least 1 star per question
  document.getElementById('testForm')?.addEventListener('submit', function(e) {
    const unanswered = [];

    document.querySelectorAll('.star-group').forEach(group => {
      const input = group.querySelector('input[type="hidden"]');
      if (!input.value) unanswered.push(group);
    });

    if (unanswered.length > 0) {
      e.preventDefault();

      // Scroll to the first unanswered question
      unanswered[0].scrollIntoView({ behavior: 'smooth', block: 'center' });

      // Add a red border temporarily
      unanswered.forEach(group => {
        group.classList.add('border', 'border-danger', 'rounded-3');
        setTimeout(() => group.classList.remove('border', 'border-danger'), 2000);
      });

        Swal.fire({ icon: 'error', title: 'Error', text: '⚠️ Please rate all questions before submitting.' });
     
    }
  });
});
</script>
@endsection
