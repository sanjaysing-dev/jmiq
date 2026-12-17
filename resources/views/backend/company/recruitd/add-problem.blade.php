@extends('backend.layouts.companymaster')
@section('title', __('add-problems'))
@section('content')

   <script src="{{ static_asset('frontend/css/jsdelivr.bootstrap-icons.css') }}"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="{{static_asset('frontend/recruit/add-problems.css')}}?v={{ setting('current_version') }}">
    <section class="my-balance-section p-b-80 p-b-sm-50 p-t-sm-30">
        <div class="container-fluid p-4">
          <div class="text-end">
            <a href="{{ url('company/dotest/'.$test->id.'/problems') }}" 
              class="d-inline-flex justify-content-center align-items-center rounded-circle bg-danger text-white" 
              style="width:40px; height:40px; text-decoration:none;">
              <i class="fas fa-times"></i>
            </a>
          </div>
  <div class="row mt-3">
    <!-- Sidebar -->
    <div class="col-md-3">
        <div class="sidebar">
            <h6>Available libraries</h6>
            <a href="#" id="doSelectQuestions"><i class="fa-solid fa-cart-shopping"></i> DoSelect questions</a>
            <a href="#" id="companyQuestions"><i class="fa-regular fa-file-lines"></i> My company questions</a>
        </div>

      <!-- Filters Card -->
      <div class="sidebar1">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="mb-0 fw-semibold text-secondary">Filters</h6>
          <button class="clear-btn" id="ClearAll">CLEAR ALL</button>
        </div>
      </div>

      <!-- Problem Type Card -->
      <div class="sidebar">
        <h6 class="fw-bold mb-2">Problem type</h6>
        <div class="d-flex flex-wrap gap-2"">
          <span class="badge-filter active">All</span>
          <span class="badge-filter">MCQ</span>
          <span class="badge-filter">True/False</span>
          <span class="badge-filter">Short</span>
        </div>
      </div>

      <!-- New Sections -->
      <div class="input-card">
        <h6 class="fw-semibold mb-2">Technology</h6>
        <input type="text" id="technologyFilter"  placeholder="Problems search with technology name..">
      </div>

      <div class="input-card">
        <h6 class="fw-semibold mb-2">Tags</h6>
        <input type="text" id="tagFilter" placeholder="Search for a tag...">
      </div>

      <div class="input-card">
        <h6 class="fw-semibold mb-2">Difficulty</h6>
        <div class="d-flex justify-content-between align-items-center">
             <select id="difficultyFilter" class="form-control">
                <option value="">All Difficulty</option>
                <option value="easy">Easy</option>
                <option value="medium">Medium</option>
                <option value="hard">Hard</option>
            </select>
        </div>
      </div>

    </div>

    <!-- Main Content -->
    <div class="col-md-9">
      <!-- Search bar -->
     <div class="search-bar">
    <div class="input-group">
        <select id="categoryFilter" class="form-control">
            <option value="">All Category</option>
            @foreach ($ManageCategory as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        <span class="input-group-text bg-white border-0">
            <i class="fa-solid fa-magnifying-glass text-muted"></i>
        </span>
        <input type="text" id="searchBox" class="form-control border-0 shadow-none"
               placeholder="Search by question title...">
        
        <!-- Clear Icon (hidden initially) -->
        <span id="clearSearch" 
            style="position:absolute; right:12px; top:50%; transform:translateY(-50%);
                    cursor:pointer; display:none; color:#999;">
            <i class="fa-solid fa-xmark"></i>
        </span>

    </div>
</div>

<div id="questionList">
    @forelse($questions as $question)
        @php
            $isAttached = in_array($question->id, $attachedIds ?? []);
            $type = strtolower($question->type ?? 'mcq');
            $difficulty = strtolower($question->difficulty ?? 'easy');
            $created_by = strtolower($question->created_by ?? '');
        @endphp
        <div class="question-card" 
            data-type="{{ $type }}" 
            data-difficulty="{{ $difficulty }}" 
            data-tech="{{ strtolower($question->technology_names ?? '') }}"
            data-owner="{{ $created_by }}"
            data-tags="{{ strtolower($question->tags_list ?? '') }}">
            <div class="question-actions">
                @if($isAttached)
                    <i class="fa-solid plus-icon add-question fa-trash"
                       data-test-id="{{ $test->id }}"
                       data-section-id="{{ $section_id }}"
                       data-question-id="{{ $question->id }}"
                       style="color: red;"></i>
                @else
                    <i class="fa-solid fa-plus plus-icon add-question"
                       data-test-id="{{ $test->id }}"
                       data-section-id="{{ $section_id }}"
                       data-question-id="{{ $question->id }}"
                       style="color: green;"></i>
                @endif
            </div>

            <h6>{{ $question->title ?? 'Untitled Question' }}</h6>
            <p class="meta">
                @php
                    $type = strtolower($question->type ?? 'mcq');
                    $typeLabels = [
                        'mcq'        => 'MCQ',
                        'true_false' => 'True/False',
                        'short'      => 'Short Answer',
                    ];
                    $label = $typeLabels[$type] ?? ucwords(str_replace('_', ' ', $type));
                @endphp
                <span><i class="fa-regular fa-list-alt"></i> {{ $label }}</span>
                <span><i class="fa-solid fa-signal"></i> {{ ucfirst($question->difficulty ?? 'Easy') }}</span>
                <span><i class="fa-regular fa-clock"></i> {{ $question->time_limit ?? 3 }} mins</span>
                <span><i class="fa-solid fa-coins"></i> {{ $question->marks ?? 5 }} points</span>
            </p>
            @if(!empty($question->technology_names))
                <p class="text-muted mb-1">
                    <i class="fa-solid fa-microchip"></i> {{ $question->technology_names }}
                </p>
            @endif
            @if(!empty($question->tags_list))
                <p class="text-muted mb-1">
                    <i class="fa-solid fa-tags"></i> {{ $question->tags_list }}
                </p>
            @endif

            <p class="mt-2 mb-0 _para">{{ Str::limit($question->question_text, 200) }}</p>
        </div>
    @empty
        <div class="text-muted px-3 py-2">No questions available in this section.</div>
    @endforelse

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
            {!! $questions->appends(request()->query())->links('pagination::bootstrap-5') !!}
        </div>
    </div>
</div>

      <!-- Question Cards -->
     
    </div>
  </div>
</div>
 

</section>


@endsection

<script>
document.addEventListener("DOMContentLoaded", function () {

    document.body.addEventListener("click", async function (e) {
        const el = e.target.closest(".add-question");
        if (!el) return;

        e.preventDefault();
        if (el.dataset.processing === "1") return;
        el.dataset.processing = "1";

        const testId = el.dataset.testId;
        const questionId = el.dataset.questionId;
        const sectionId = el.dataset.sectionId;
        const isAdding = el.classList.contains("fa-plus");

        try {
            let url, body = {};

            if (isAdding) {
                url = `/company/dotest/${testId}/section/${sectionId}/add-question/${questionId}`;
            } else {
                url = `/company/dotest/${testId}/questions/detach`;
                body = { question_id: questionId };
            }

            const res = await fetch(url, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                    "Accept": "application/json",
                    "Content-Type": "application/json"
                },
                body: Object.keys(body).length ? JSON.stringify(body) : null
            });

            const data = await res.json();

            if (data.success || data.status === "ok") {
                if (isAdding) {
                    el.classList.remove("fa-plus");
                    el.classList.add("fa-trash");
                    el.style.color = "red";
                    Swal.fire({
                        icon: "success",
                        title: "Problem added!",
                        timer: 1200,
                        showConfirmButton: false
                    });
                } else {
                    el.classList.remove("fa-trash");
                    el.classList.add("fa-plus");
                    el.style.color = "green";
                    Swal.fire({
                        icon: "success",
                        title: "🗑 Problem removed!",
                        timer: 1200,
                        showConfirmButton: false
                    });
                }
            } else {
                Swal.fire("⚠ Something went wrong!");
            }
        } catch (err) {
            console.error(err);
            Swal.fire("⚠ Server error while updating question!");
        } finally {
            delete el.dataset.processing;
        }
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    let searchBox = document.getElementById("searchBox");
    let clearBtn = document.getElementById("clearSearch");
    let testId = "{{ $test->id }}";
    let sectionId = "{{ $section_id }}";

    let attachedIds = new Set(@json($attachedQuestionIds ?? []));

    function attachHandlers(el) {
        el.addEventListener("click", async function handler(e) {
            e.preventDefault();
            if (el.dataset.processing === "1") return;
            el.dataset.processing = "1";

            let questionId = el.dataset.questionId;

            try {
                if (el.classList.contains("fa-plus")) {
                    let res = await fetch(`/company/dotest/${testId}/section/${sectionId}/add-question/${questionId}`, {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                            "Accept": "application/json",
                            "Content-Type": "application/json"
                        }
                    });
                    let data = await res.json();
                    if (data.success) {
                        attachedIds.add(parseInt(questionId)); 
                        el.classList.remove("fa-plus");
                        el.classList.add("fa-trash");
                        el.style.color = "red"; 
                        Swal.fire({ icon: "success", title: " Problem added!", timer: 1200, showConfirmButton: false });
                    } else {
                        Swal.fire("⚠ Something went wrong");
                    }
                } else if (el.classList.contains("fa-trash")) {
                    let res = await fetch(`/company/dotest/${testId}/questions/detach`, {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                            "Accept": "application/json",
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({ question_id: questionId })
                    });
                    let resp = await res.json();
                    if (resp.status === "ok") {
                        attachedIds.delete(parseInt(questionId)); 
                        el.classList.remove("fa-trash");
                        el.classList.add("fa-plus");
                        el.style.color = "green"; 
                        Swal.fire({ icon: "success", title: "🗑 Problem removed!", timer: 1200, showConfirmButton: false });
                    } else {
                        Swal.fire("⚠ Something went wrong");
                    }
                }
            } catch (err) {
                Swal.fire("⚠ Something went wrong");
            } finally {
                delete el.dataset.processing;
            }
        });
    }

    // Initial attach
    document.querySelectorAll(".add-question").forEach(el => attachHandlers(el));

    searchBox.addEventListener("keyup", function() {
    let keyword = this.value.trim();

    // Show or hide clear button
    clearBtn.style.display = keyword.length > 0 ? "block" : "none";

    // If search is empty → Reload ALL questions
    if (keyword === "") {
        loadAllQuestions(); // call function below
        return;
    }

    searchQuestions(keyword);
});

// Click clear button
clearBtn.addEventListener("click", function() {
    searchBox.value = "";
    clearBtn.style.display = "none";
    loadAllQuestions();
});

    // Search AJAX
    function searchQuestions(keyword) {
    fetch(`/company/dotest/${testId}/questions/search?search=${encodeURIComponent(keyword)}`)
        .then(res => res.json())
        .then(renderQuestionList);
    }

    function loadAllQuestions() {
        fetch(`/company/dotest/${testId}/questions/search?search=`)
            .then(res => res.json())
            .then(renderQuestionList);
    }

    function renderQuestionList(data) {
        let html = "";
        if (data.length > 0) {
            data.forEach(q => {
                let isAttached = attachedIds.has(q.id);
                html += `
                    <div class="question-card">
                        <i class="fa-solid ${isAttached ? 'fa-trash' : 'fa-plus'} plus-icon add-question" 
                        data-question-id="${q.id}" 
                        style="color: ${isAttached ? 'red' : 'green'};"></i>
                        <h6>${q.title ?? 'Untitled Question'}</h6>
                        <p class="meta">
                        <span><i class="fa-regular fa-list-alt"></i> ${q.type}</span>
                        <span><i class="fa-solid fa-signal"></i> ${q.difficulty}</span>
                        <span><i class="fa-regular fa-clock"></i> ${q.time_limit ?? 3} mins</span>
                        <span><i class="fa-solid fa-coins"></i> ${q.marks ?? 5} points</span>
                        </p>
                        <p class="mt-2 mb-0 _para">${q.question_text.substring(0,200)}</p>
                    </div>`;
            });
        } else {
            html = "<p>No questions found</p>";
        }

        document.getElementById("questionList").innerHTML = html;
        document.querySelectorAll(".add-question").forEach(el => attachHandlers(el));
    }


    // category filter 
    const categoryFilter = document.getElementById("categoryFilter");

        categoryFilter.addEventListener("change", function () {
            let category_id = this.value;

            fetch(`/company/dotest/${testId}/questions/filter?category_id=${encodeURIComponent(category_id)}`)
                .then(res => res.json())
                .then(data => {
                    let html = "";
                    if (data.length > 0) {
                        data.forEach(q => {
                            let isAttached = attachedIds.has(q.id);

                            html += `
                            <div class="question-card">
                                <i class="fa-solid ${isAttached ? 'fa-trash' : 'fa-plus'} plus-icon add-question" 
                                data-question-id="${q.id}" 
                                style="color: ${isAttached ? 'red' : 'green'};"></i>
                                <h6>${q.title ?? 'Untitled Question'}</h6>
                                <p class="meta">
                                <span><i class="fa-regular fa-list-alt"></i> ${q.type}</span>
                                <span><i class="fa-solid fa-signal"></i> ${q.difficulty}</span>
                                <span><i class="fa-regular fa-clock"></i> ${q.time_limit ?? 3} mins</span>
                                <span><i class="fa-solid fa-coins"></i> ${q.marks ?? 5} points</span>
                                </p>
                                <p class="mt-2 mb-0 _para">${q.question_text.substring(0,200)}</p>
                            </div>`;
                        });
                    } else {
                        html = "<p>No questions found for this category</p>";
                    }

                    document.getElementById("questionList").innerHTML = html;

                    // Re-bind handlers
                    document.querySelectorAll(".add-question").forEach(el => attachHandlers(el));
                });
        });

});

// question type filter
document.addEventListener('DOMContentLoaded', () => {
    const filters = document.querySelectorAll('.badge-filter');
    const questions = document.querySelectorAll('.question-card');

    filters.forEach(filter => {
        filter.addEventListener('click', () => {
            
            filters.forEach(f => f.classList.remove('active'));

            filter.classList.add('active');

            const selectedType = filter.textContent.trim().toLowerCase();

            questions.forEach(card => {
                const cardType = card.getAttribute('data-type').toLowerCase();

                if (selectedType === 'all') {
                    card.style.display = 'block';
                } else if (
                    (selectedType === 'mcq' && cardType === 'mcq') ||
                    (selectedType === 'true/false' && cardType === 'true_false') ||
                    (selectedType === 'short' && cardType === 'short')
                ) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});

// difficulty filter
document.addEventListener('DOMContentLoaded', () => {
    const niceSelect = document.querySelector('#difficultyFilter + .nice-select');
    if (!niceSelect) {
        console.warn('Nice select element not found.');
        return;
    }

    niceSelect.addEventListener('click', (e) => {
        const option = e.target.closest('.option');
        if (!option) return;

        const selectedDifficulty = (option.getAttribute('data-value') || '').trim().toLowerCase();
        console.log('difficulty filter triggered via nice-select:', selectedDifficulty);

        const questions = document.querySelectorAll('.question-card');

        questions.forEach(card => {
            const diff = (card.getAttribute('data-difficulty') || '').trim().toLowerCase();
            card.style.display = (selectedDifficulty === '' || selectedDifficulty === 'all' || diff === selectedDifficulty)
                ? ''
                : 'none';
        });
    });
});

// Technology Filter
document.addEventListener('DOMContentLoaded', () => {
    const techInput = document.getElementById('technologyFilter');
    if (!techInput) return;

    techInput.addEventListener('keyup', () => {
        const searchValue = techInput.value.trim().toLowerCase();
        const questions = document.querySelectorAll('.question-card');
console.log('searchValue' , searchValue);
console.log('questions' , questions);
        questions.forEach(card => {
            const techNames = (card.getAttribute('data-tech') || '').toLowerCase();
            if (searchValue === '' || techNames.includes(searchValue)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
});

// tag filter
document.addEventListener('DOMContentLoaded', () => {
  const tagInput = document.getElementById('tagFilter');
  if (!tagInput) return;

  tagInput.addEventListener('keyup', () => {
    const searchValue = tagInput.value.trim().toLowerCase();
    const questions = document.querySelectorAll('.question-card');

    questions.forEach(card => {
      const tags = (card.getAttribute('data-tags') || '').toLowerCase();
      if (searchValue === '' || tags.includes(searchValue)) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  });
});

document.addEventListener('DOMContentLoaded', () => {
  const companyBtn = document.getElementById('companyQuestions');
  const doSelectBtn = document.getElementById('doSelectQuestions');
  const questions = document.querySelectorAll('.question-card');

    const currentCompanyId = "{{ auth()->id() }}";

  if (!companyBtn || !doSelectBtn) return;

  companyBtn.addEventListener('click', (e) => {
    e.preventDefault();
    companyBtn.classList.add('active');
    doSelectBtn.classList.remove('active');

    questions.forEach(card => {
      const createdBy = card.getAttribute('data-owner');
      if (createdBy === currentCompanyId) {
        card.style.display = ''; 
      } else {
        card.style.display = 'none'; 
      }
    });
  });

  doSelectBtn.addEventListener('click', (e) => {
    e.preventDefault();
    doSelectBtn.classList.add('active');
    companyBtn.classList.remove('active');

    questions.forEach(card => {
      card.style.display = ''; 
    });
  });
});


// clear all filter
document.addEventListener('DOMContentLoaded', () => {
  const clearAllBtn = document.getElementById('ClearAll');
  if (!clearAllBtn) return;

  clearAllBtn.addEventListener('click', () => {
    console.log('Clearing all filters...');

    const badges = document.querySelectorAll('.badge-filter');
    badges.forEach(badge => badge.classList.remove('active'));
    const allBadge = Array.from(badges).find(b => b.textContent.trim().toLowerCase() === 'all');
    if (allBadge) allBadge.classList.add('active');

    const difficultySelect = document.getElementById('difficultyFilter');
    if (difficultySelect) {
      difficultySelect.value = ''; 
      if (typeof $ !== 'undefined' && $(difficultySelect).hasClass('nice-select-initialized')) {
        $(difficultySelect).niceSelect('update');
      } else if (document.querySelector('#difficultyFilter + .nice-select')) {
        const nice = document.querySelector('#difficultyFilter + .nice-select');
        nice.querySelector('.current').textContent = 'All Difficulty';
        nice.querySelectorAll('.option').forEach(opt => opt.classList.remove('selected'));
        const firstOpt = nice.querySelector('.option[data-value=""]');
        if (firstOpt) firstOpt.classList.add('selected');
      }
    }

    const techInput = document.getElementById('technologyFilter');
    if (techInput) techInput.value = '';

    const questions = document.querySelectorAll('.question-card');
    questions.forEach(card => (card.style.display = ''));

    const tagInput = document.getElementById('tagFilter');
    if (tagInput) tagInput.value = '';


    console.log('All filters cleared');
  });
});




</script>
