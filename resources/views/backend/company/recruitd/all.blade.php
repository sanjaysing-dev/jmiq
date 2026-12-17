@extends('backend.layouts.companymaster')
@section('title', __('recruit'))
@section('content')

  <link rel="stylesheet" href="{{ static_asset('frontend/css/jsdelivr.bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ static_asset('frontend/css/company-style.css') }}?v={{ time() }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="{{static_asset('frontend/recruit/all-test.css')}}?v={{ setting('current_version') }}">
    <section class="my-balance-section p-b-80 p-b-sm-50 p-t-sm-30">
        <ul class="nav nav-tabs justify-content-center bg-white shadow-sm">
  <li class="nav-item">
    <a class="nav-link " href="{{ url('company/dotest') }}">
      <i class="fa-solid fa-briefcase fa-2x text-primary"></i>
      <div class="mt-2 text-primary">Recruit Home</div>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link active" href="{{ url('company/dotest/all') }}">
      <i class="fa-solid fa-clipboard-list fa-2x text-primary"></i>
      <div class="mt-2 text-primary">Tests</div>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#">
      <i class="fa-solid fa-folder-open fa-2x text-primary"></i>
      <div class="mt-2 text-primary">Library</div>
    </a>
  </li>
</ul>
<div class="container-fluid my-4">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-3 col-lg-2">
        <div class="sidebar">
          <h6>Test Type</h6>
          <div class="form-check mb-2">
            <input class="form-check-input" type="radio" name="categoryFilter" id="allTests" value="all" checked>
            <label class="form-check-label" for="allTests">All Tests</label>
          </div>
          <div class="mb-3">
              @foreach($manageTestcategory as $category)
                  <div class="form-check mb-2">
                      <input class="form-check-input" 
                            type="radio" 
                            name="categoryFilter" 
                            id="category_{{ $category->id }}" 
                            value="{{ $category->id }}" 
                            required>
                      <label class="form-check-label" for="category_{{ $category->id }}">
                          {{ $category->name }}
                      </label>
                  </div>
              @endforeach
          </div>
          <h6>Filters</h6>
          
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="archived">
            <label class="form-check-label" for="archived">Archived tests</label>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="col-md-9 col-lg-10">
        <!-- Search + Create -->
        <div class="search-bar">
          <input type="text" id="searchTest" placeholder="Search for a test...">
          <a href="#" id="new" class="btn-create" data-bs-toggle="modal" data-bs-target="#manualModal">
            <i class="fa fa-plus-circle me-2"></i> CREATE NEW TEST
          </a>
          <a href="{{route('company.manage-categories.index')}}" id="newQuest" class="btn-create btn-new-ques">
            <i class="fa fa-plus-circle me-2"></i> CREATE NEW QUESTION
          </a>
          <a href="#" id="csvOption" class="btn-create btn-new-ques" data-bs-toggle="modal" data-bs-target="#csvModal">
            <i class="fa fa-plus-circle me-2"></i> UPLOAD CSV
          </a>
          <a href="#" id="csvOption" class="btn-create btn-new-ques" data-bs-toggle="modal" data-bs-target="#AIModal">
            <i class="fa fa-plus-circle me-2"></i> GENERATE AI QUESTION
          </a>
        </div>

        <!-- Test List -->
        <div class="test-list">
    @forelse($data as $test)
        <div class="test-item d-flex-test" data-status="{{ $test['test_status'] }}" data-category="{{$test['test_category']}}">
            <div>
                <div class="title">
                  <a style="text-decoration:none;" href="{{ url('company/dotest/' . $test['test_id'] . '/problems') }}">
                      {{ $test['test_name'] }}
                  </a>
                    <i class="fa fa-check-circle"></i>
                </div>
                <div class="meta">
                    <span>
                        <i class="fa-regular fa-file-lines"></i>
                        {{ $test['total_questions'] }} problems in {{ $test['total_sections'] }} sections
                    </span>
                    <span>
                        <i class="bi bi-clock"></i>
                        {{ $test['duration'] }} minutes
                    </span>
                    <span>
                        <i class="fas fa-users"></i>
                        {{ $test['total_students'] ?? 0 }} candidate
                    </span>
                    <span>
                        <i class="fas fa-th-large"></i>
                        {{ $test['total_points'] ?? 0 }} points
                    </span>
                    <span>
                        <i class="fas fa-user"></i>
                        {{ $test['created_by'] ?? 'N/A' }}
                    </span>
                </div>
            </div>
            <div class="actions ms-auto">
               @if($test['is_canceled'] == 1)
                <button class="btn btn-outline-danger" type="button">
                  Canceled
                </button>
              @endif
              @if($test['test_status'] == 'archived')
                <button class="btn btn-primary _arch" type="button">
                  Archived
                </button>
              @endif
                <i class="bi bi-person-plus-fill"></i>
                <i class="bi bi-bar-chart-fill"></i>
                <i class="bi bi-three-dots-vertical"></i>
            </div>
        </div>
    @empty
        <div class="no-tests text-center p-3">
            <i class="fa fa-info-circle"></i> No tests found.
        </div>
    @endforelse
</div>

     <!-- Button -->



<!-- Modal -->
<div class="modal fade" id="manualModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:8px; overflow:hidden;">
      
      <!-- Header -->
      <div class="modal-header" style="background:#3f51b5; color:#fff !important; border:none;">
        <h5 class="modal-title">Create a new test</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- Body -->
      <form action="{{ route('company.dotest.store') }}" method="POST" id="createTestForm">
        @csrf
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label text-muted">Name</label>
            <input type="text" name="name" id="testName"
              class="form-control border-0 border-bottom rounded-0 shadow-none"
              placeholder="Name" required>
            <small class="text-muted">A descriptive name helps</small>
          </div>
          <div class="mb-3">
            <label class="form-label text-muted">Duration (in minutes)</label>
            <input type="number" name="duration" id="testDuration"
              class="form-control border-0 border-bottom rounded-0 shadow-none"
              value="120" min="1" max="180" required>
            <small class="text-muted">Must be between 1–180. The time candidate gets to finish this test.</small>
          </div>
        </div>

        <!-- Footer -->
        <div class="modal-footer d-flex border-0">
          <button type="button" class="btn btn-light text-danger fw-semibold" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i> CANCEL
          </button>
          <button type="submit" id="createBtn" class="btn btn-secondary fw-semibold" disabled>
            <i class="bi bi-plus-circle me-1"></i> CREATE TEST
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Upload CSV Modal -->
<div class="modal fade" id="csvModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:8px; overflow:hidden;">

      <!-- Header -->
      <div class="modal-header" style="background:#3f51b5; color:#fff !important; border:none;">
        <h5 class="modal-title">
          <i class="bi bi-file-earmark-spreadsheet me-1"></i> Upload CSV
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body -->
      <form action="{{ route('company.dotest.upload-csv') }}" method="POST" enctype="multipart/form-data" id="uploadCsvForm">
        @csrf
        <div class="modal-body p-4">
          
          <!-- CSV File Upload -->
          <div class="mb-3">
            <label for="csv_file" class="form-label text-muted fw-semibold">Select CSV File</label>
            <input type="file" name="csv_file" id="csv_file" class="form-control" accept=".csv" required>
            <small class="text-muted">
              Upload a .CSV file containing multiple questions and options.
            </small>
            <br><br>
            <p>
              <strong>Required columns:</strong> category_name, title, question_text, type, difficulty, marks, time_limit, technology_name, tags, option_a, option_b, option_c, option_d, correct_answer</strong>
            </p>
          </div>
        </div>

        <!-- Footer -->
        <div class="modal-footer d-flex border-0">
          <button type="button" class="btn btn-light text-danger fw-semibold" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i> CANCEL
          </button>
          <button type="submit" id="uploadCsvBtn" class="btn btn-primary fw-semibold">
            <i class="bi bi-upload me-1"></i> UPLOAD CSV
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- AI Question Generation Modal -->
<div class="modal fade" id="AIModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius:8px; overflow:hidden;">

      <!-- Header -->
      <div class="modal-header" style="background:#3f51b5; color:#fff !important; border:none;">
        <h5 class="modal-title">
          <i class="fa fa-brain me-2"></i> Generate Questions with AI
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body -->
      <form action="{{ route('company.dotest.ai.generate') }}" method="POST" id="aiQuestionForm">
        @csrf
        <div class="modal-body p-4">

          <!-- Topic -->
          <div class="mb-3">
            <label for="topic" class="form-label text-muted fw-semibold">Topic</label>
            <input type="text" name="topic" id="topic" class="form-control" placeholder="Enter topic for AI to generate questions..." required>
            <small class="text-muted">Example: OOP concepts in Java, Data Structures, Cloud Computing basics</small>
          </div>

          <!-- Category -->
          <div class="mb-3">
            <label for="category" class="form-label text-muted fw-semibold">Category</label>
            <select name="category" id="category" class="form-select" required>
              <option value="">Select Category</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>

          <!-- Technologies -->
          <div class="mb-3">
            <label for="technology" class="form-label text-muted fw-semibold">Technologies</label>
            <select name="technology" id="technology" class="form-select"  required>
              @foreach($technologies as $tech)
                <option value="{{ $tech->name }}">{{ $tech->name }}</option>
              @endforeach
            </select>
          </div>

          <!-- Difficulty -->
          <div class="mb-3">
            <label for="difficulty" class="form-label text-muted fw-semibold">Difficulty</label>
            <select name="difficulty" id="difficulty" class="form-select" required>
              <option value="">Select Difficulty</option>
              <option value="easy">Easy</option>
              <option value="medium">Medium</option>
              <option value="hard">Hard</option>
            </select>
          </div>

          <!-- Type -->
          <div class="mb-3">
            <label for="type" class="form-label text-muted fw-semibold">Type</label>
            <select name="type" id="type" class="form-select" required>
              <option value="">Select Type</option>
              <option value="mcq">MCQ</option>
              <option value="true_false">True/False</option>
              <option value="short_answer">Short Answer</option>
            </select>
          </div>

        </div>

        <!-- Footer -->
        <div class="modal-footer d-flex border-0">
          <button type="button" class="btn btn-light text-danger fw-semibold" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i> CANCEL
          </button>
          <button type="submit" id="generateAiBtn" class="btn btn-primary fw-semibold">
            <i class="fa fa-robot me-1"></i> GENERATE QUESTION
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- AI Question Review Modal -->
<div class="modal fade" id="AIReviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content" style="border-radius:8px; overflow:hidden;">

      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">
          <i class="fa fa-list-check me-2"></i> Review & Select AI-Generated Questions
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-bordered align-middle" id="aiQuestionsTable">
            <thead class="table-light">
              <tr>
                <th style="width:5%">Select</th>
                <th>Question</th>
                <th>Options</th>
                <th style="width:10%">Correct</th>
                <th style="width:10%">Marks</th>
                <th style="width:10%">Time Limit</th>
                <th style="width:15%">Tags</th>
              </tr>
            </thead>
            <tbody id="aiQuestionsBody">
              <tr>
                <td colspan="4" class="text-center text-muted">No questions generated yet.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="modal-footer d-flex border-0 justify-content-between">
        <button type="button" class="btn btn-light text-danger fw-semibold" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i> CANCEL
        </button>
        <button type="button" id="saveSelectedQuestions" class="btn btn-success fw-semibold">
          <i class="fa fa-save me-1"></i> SAVE SELECTED QUESTIONS
        </button>
      </div>

    </div>
  </div>
</div>





        <!-- Pagination -->
       {{-- Pagination links --}}
      <div class="d-flex justify-content-between align-items-center mt-3" style="float:right">
          {{ $data->links('pagination::bootstrap-5') }}
      </div>

      </div>
    </div>
  </div>

</section>


@endsection

<script>
document.addEventListener("DOMContentLoaded", function () {
  let nameInput = document.getElementById("testName");
  let durationInput = document.getElementById("testDuration");
  let createBtn = document.getElementById("createBtn");

  function validateForm() {
    let nameValid = nameInput.value.trim().length > 0;
    let duration = parseInt(durationInput.value, 10);
    let durationValid = duration >= 1 && duration <= 180;

    createBtn.disabled = !(nameValid && durationValid);
  }

  nameInput.addEventListener("input", validateForm);
  durationInput.addEventListener("input", validateForm);

  validateForm(); // Initial call (disable on load)
});

document.addEventListener("DOMContentLoaded", function () {
  const testName = document.getElementById('testName');
  const createBtn = document.getElementById('createBtn');

  testName.addEventListener('input', function() {
    if (this.value.trim() === "") {
      createBtn.disabled = true;
      createBtn.classList.remove("enabled");
    } else {
      createBtn.disabled = false;
      createBtn.classList.add("enabled");
    }
  });
});

/* search functionality */
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchTest");
    const testItems = document.querySelectorAll(".test-item");
    const noTestsMessage = document.querySelector(".no-tests");

    if (noTestsMessage) noTestsMessage.style.display = "none";

    searchInput.addEventListener("keyup", function () {
      console.log('search test');
        const query = this.value.trim().toLowerCase();
        console.log('query' , query);
        let visibleCount = 0;

        testItems.forEach(item => {
          console.log('item', item);
            const title = item.querySelector(".title").textContent.toLowerCase();
            const meta = item.querySelector(".meta").textContent.toLowerCase();
console.log('title', title);
            if (title.includes(query) || meta.includes(query)) {
                item.style.display = "flex"; 
                visibleCount++;
            } else {
                item.style.display = "none"; 
            }
        });

        if (noTestsMessage) {
            noTestsMessage.style.display = visibleCount === 0 ? "block" : "none";
        }
    });
});

/* upload CSV code  */
document.addEventListener("DOMContentLoaded", function () {
    const uploadForm = document.getElementById('uploadCsvForm');
    if (!uploadForm) return; 

    uploadForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        const uploadBtn = document.getElementById('uploadCsvBtn');
        uploadBtn.disabled = true;
        uploadBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Uploading...';

        fetch("{{ route('company.dotest.upload-csv') }}", {
            method: "POST",
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            uploadBtn.disabled = false;
            uploadBtn.innerHTML = '<i class="bi bi-upload me-1"></i> UPLOAD CSV';
            
            if (data.status === 'success' || data.status === 'partial') {
              const csvModal = bootstrap.Modal.getInstance(document.getElementById('csvModal'));
              if (csvModal) csvModal.hide();

                let msg = `<strong>${data.message}</strong>`;
                if (data.errors?.length) {
                    msg += `<br><br><ul style="text-align:left;">` + 
                        data.errors.map(e => `<li><b>Line ${e.line}:</b> ${e.error}</li>`).join('') + 
                        `</ul>`;
                }

                Swal.fire({
                    icon: data.status === 'success' ? 'success' : 'info',
                    title: data.status === 'success' ? 'Upload Successful!' : 'Partial Upload',
                    html: msg,
                    confirmButtonText: 'OK',
                    customClass: {
                        popup: 'rounded-3 shadow-lg'
                    }
                }).then(() => {
                    if (data.status !== 'partial') {
                        location.reload();
                    }
                });

            } else {
              const csvModal = bootstrap.Modal.getInstance(document.getElementById('csvModal'));
              if (csvModal) csvModal.hide();
              
                let msg = `<strong>${data.message}</strong>`;
                if (data.errors?.length) {
                    msg += `<br><br><ul style="text-align:left;">` + 
                        data.errors.map(e => `<li><b>Line ${e.line}:</b> ${e.error}</li>`).join('') + 
                        `</ul>`;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Upload Failed',
                    html: msg,
                    confirmButtonText: 'Close'
                });
            }
        })
        .catch(err => {
            console.error("CSV upload error:", err);
            uploadBtn.disabled = false;
            uploadBtn.innerHTML = '<i class="bi bi-upload me-1"></i> UPLOAD CSV';
            const csvModal = bootstrap.Modal.getInstance(document.getElementById('csvModal'));
              if (csvModal) csvModal.hide();
            Swal.fire({
                icon: 'error',
                title: 'Server Error',
                text: 'Failed to upload CSV. Please try again.',
                confirmButtonText: 'Close'
            });
        });

    });
});


/* AI Generate Question */
  document.addEventListener("DOMContentLoaded", function () {
      const aiForm = document.getElementById('aiQuestionForm');
      const aiReviewModal = new bootstrap.Modal(document.getElementById('AIReviewModal'));
      const aiQuestionsBody = document.getElementById('aiQuestionsBody');
      const saveBtn = document.getElementById('saveSelectedQuestions');

      if (!aiForm) return;

      const aiModalEl = document.getElementById('AIModal');
      aiModalEl.addEventListener('hidden.bs.modal', () => {
          aiForm.reset();
      });

      aiForm.addEventListener('submit', function (e) {
          e.preventDefault();

          const formData = new FormData(this);
          const btn = document.getElementById('generateAiBtn');
          btn.disabled = true;
          btn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Generating...';

          fetch("{{ route('company.dotest.ai.generate') }}", {
              method: "POST",
              body: formData,
              headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
          })
          .then(res => res.json())
          .then(data => {
              btn.disabled = false;
              btn.innerHTML = '<i class="fa fa-robot me-1"></i> GENERATE QUESTION';

              const modal = bootstrap.Modal.getInstance(document.getElementById('AIModal'));
              if (modal) modal.hide();

              if (data.status === 'success') {
                  // Store generated questions
                  window.generatedQuestions = data.data;

                  // Store AI form details for later use
                  window.aiMeta = {
                      topic: aiForm.querySelector('#topic').value,
                      category: aiForm.querySelector('#category').value,
                      technology: aiForm.querySelector('#technology').value,
                      difficulty: aiForm.querySelector('#difficulty').value,
                      type: aiForm.querySelector('#type').value,
                  };

                  Swal.fire({
                      icon: 'success',
                      title: 'Questions Generated!',
                      html: `<p>${data.message}</p><p class="text-secondary mt-2">Let me show the question list...</p>`,
                      timer: 4000,
                      timerProgressBar: true,
                      showConfirmButton: false,
                      didClose: () => {
                          aiQuestionsBody.innerHTML = "";

                          data.data.forEach((q, i) => {
                              aiQuestionsBody.innerHTML += `
                                  <tr>
                                      <td class="text-center">
                                          <input type="checkbox" class="form-check-input select-question" data-index="${i}">
                                      </td>
                                      <td>${q.question}</td>
                                      <td>
                                          <ul class="list-unstyled mb-0">
                                              <li><b>A:</b> ${q.option_a}</li>
                                              <li><b>B:</b> ${q.option_b}</li>
                                              <li><b>C:</b> ${q.option_c}</li>
                                              <li><b>D:</b> ${q.option_d}</li>
                                          </ul>
                                      </td>
                                      <td><span class="badge bg-success">${q.correct_answer}</span></td>
                                      <td>
                                          <input type="number" class="form-control form-control-sm marks-input" data-index="${i}" placeholder="Marks (10-200)" min="10" max="200" value="10">
                                      </td>
                                      <td>
                                          <input type="number" class="form-control form-control-sm time-input" data-index="${i}" placeholder="Time (10-180)" min="10" max="180" value="10">
                                      </td>
                                      <td>
                                          <input type="text" class="form-control form-control-sm tag-input" data-index="${i}" placeholder="Tags (comma separated)" value="ai,auto">
                                      </td>
                                  </tr>
                              `;
                          });

                          aiReviewModal.show();
                      }
                  });

              } else {
                  Swal.fire({
                      icon: 'error',
                      title: 'Generation Failed',
                      text: data.message || 'Unable to generate questions.',
                  });
              }
          })
          .catch(err => {
              console.error("AI Generation Error:", err);
              btn.disabled = false;
              btn.innerHTML = '<i class="fa fa-robot me-1"></i> GENERATE QUESTION';
              Swal.fire({
                  icon: 'error',
                  title: 'Server Error',
                  text: 'Something went wrong while generating questions.',
              });
          });
      });

    // Save selected questions
    saveBtn.addEventListener('click', function () {
        const selectedIndexes = Array.from(document.querySelectorAll('.select-question:checked')).map(cb => cb.dataset.index);

        if (selectedIndexes.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'No Questions Selected',
                text: 'Please select at least one question to save.'
            });
            return;
        }

        // Collect selected questions with form metadata
        const selectedQuestions = selectedIndexes.map(i => {
            const q = window.generatedQuestions[i];
            const marks = document.querySelector(`.marks-input[data-index="${i}"]`).value || 10;
            const time = document.querySelector(`.time-input[data-index="${i}"]`).value || 10;
            const tags = document.querySelector(`.tag-input[data-index="${i}"]`).value || "ai";

            return {
                ...q,
                marks: parseInt(marks),
                time_limit: parseInt(time),
                tags: tags.split(",").map(t => t.trim()),
                topic: window.aiMeta.topic,
                category: window.aiMeta.category,
                technology: window.aiMeta.technology,
                difficulty: window.aiMeta.difficulty,
                type: window.aiMeta.type,
            };
        });

        fetch("{{ route('company.dotest.ai.save') }}", {
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ questions: selectedQuestions })
        })
        .then(res => res.json())
        .then(data => {
            const AIReviewModal = bootstrap.Modal.getInstance(document.getElementById('AIReviewModal'));
            if (AIReviewModal) AIReviewModal.hide();

            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Questions Saved!',
                    text: data.message,
                    timer: 3000,
                    showConfirmButton: false
                }).then(() => location.reload());
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Save Failed',
                    text: data.message || 'Unable to save selected questions.'
                });
            }
        })
        .catch(err => {
            console.error('Save Error:', err);
            Swal.fire({
                icon: 'error',
                title: 'Server Error',
                text: 'Something went wrong while saving questions.'
            });
        });
    });
});


document.addEventListener("DOMContentLoaded", function () {
  const checkbox = document.getElementById("archived");
  const testItems = document.querySelectorAll(".test-item");
  const categoryRadios = document.querySelectorAll('input[name="categoryFilter"]');

  checkbox.addEventListener("change", function () {
    filterTests();
  });

  categoryRadios.forEach(radio => {
    radio.addEventListener("change", function () {
      filterTests();
    });
  });

  function filterTests() {
    const showArchivedOnly = checkbox.checked;
    const selectedCategory = document.querySelector('input[name="categoryFilter"]:checked')?.value;

    testItems.forEach(item => {
      const status = item.getAttribute("data-status");
      const category = item.getAttribute("data-category");

      let shouldShow = true;

      if (showArchivedOnly && status !== "archived") {
        shouldShow = false;
      }

      if (selectedCategory && selectedCategory !== "all" && category !== selectedCategory) {
        shouldShow = false;
      }

      item.style.display = shouldShow ? "" : "none";
    });
  }
});



</script>
