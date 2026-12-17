<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Test for Students - Circle Plus Accordion</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    body { background: #f4f6fa; min-height: 100vh; margin: 0;}
    .container { justify-content: center; align-items: center; }
    .main-card { max-width: 1100px; width: 100%; }
    .header-icon {
      width: 62px; height: 62px; background: #d9d9d9;
      border-radius: 10px; display: flex; align-items: center; justify-content: center;
      font-size: 2.5rem; margin-right: 18px;
    }
    .info-box {
      background: #cedde65c; border-radius: 4px;
      padding: 18px 18px 18px 28px; margin-bottom: 18px; display: flex;
      align-items: flex-start; gap: 13px; font-size: 1.09rem;
    }
    .info-box i {color: #252222;; font-size: 1.35rem; }
    /* Remove default arrow */
    .accordion-button::after {
      display: none;
    }
    /* Add custom circular plus button */
    .custom-icon {
      margin-left: auto;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: #252222;
      box-shadow: 0 0 0 2px #ececec;
      transition: background 0.2s, border 0.2s;
    }
    .custom-icon i {
      color: #fff;
      font-size: 0.9rem;
      transition: transform 0.2s;
    }
    .accordion-button:not(.collapsed) .custom-icon {
      background: #252222;
    }
    .accordion-button:not(.collapsed) .custom-icon i {
      content: '';
    }
    .accordion-button {
    background-color: #cedde65c !important;
    }
     .table-container {
      margin: 20px;
      padding: 30px;
      background-color: #f9f9f9;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    table.clean-table {
      width: 100%;
      border-collapse: collapse;
    }

    table.clean-table th,
    table.clean-table td {
      padding: 16px;
      text-align: center;
    }

    table.clean-table thead th {
      background-color: #f2f2f2;
    color: #2296e6;
    }

    

    /* ✅ Only horizontal borders */
    table.clean-table tr {
      border-bottom: 1px solid #ddd;
    }

    /* ❌ Remove vertical borders */
    table.clean-table td,
    table.clean-table th {
      border: none !important;
    }

    /* Left-align last column (Libraries Available) */
    table.clean-table td:last-child,
    table.clean-table th:last-child {
      text-align: left;
      padding-left: 20px;
    }
       .contact-section {
      background-color: #fff;
      padding: 30px 20px;
      text-align: center;
    }

    .contact-box {
      display: flex;
      align-items: center;
      flex-direction: column;
      padding: 15px;
    }

    .contact-icon {
      font-size: 24px;
      margin-bottom: 5px;
    }

    .contact-main {
      font-weight: 700;
      font-size: 1.1rem;
    }

    .contact-subtext {
      font-size: 0.95rem;
      color: #444;
      margin-top: 4px;
    }

    /* Responsive Flex Container */
    .contact-container {
      display: flex;
      justify-content: space-around;
      flex-wrap: wrap;
    }

    @media (max-width: 768px) {
      .contact-box {
        margin-bottom: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container">

    <div class="main-card mt-5">
      <div class="d-flex align-items-center mb-2">
        <span class="header-icon"><i class="fa-solid fa-building"></i></span>
        <div>
          <h2 class="mb-0 fw-semibold">test for students</h2>
          <div class="text-secondary">By Pudvi Investment Solutions (P) Ltd</div>
        </div>
      </div>
      <div class="table-container">
      <a href="#" class="d-inline-block mb-3 text-primary text-decoration-none mt-4">
        <i class="fa-solid fa-arrow-left"></i> GO BACK TO ASSESSMENT
      </a>
      <div class="info-box mt-3">
        <i class="fa-solid fa-circle-info"></i>
        <span>
          Please find below the general instructions and information about DoSelect's assessment environment. We highly recommend that you go through this before you start taking the assessment.
        </span>
      </div>
      <div class="accordion mt-5 mb-5" id="faqAccordion">
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
              Why am I being forced to give an assessment in full-screen mode?
              <span class="custom-icon"><i class="fa-solid fa-plus"></i></span>
            </button>
          </h2>
          <div id="collapse1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Full-screen mode ensures test integrity.
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
              I'm not able to see question and images? What should I do?
              <span class="custom-icon"><i class="fa-solid fa-plus"></i></span>
            </button>
          </h2>
          <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Please check your connection and refresh the page.
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed d-flex" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
              I don't understand the problem statement, what should I do?
              <span class="custom-icon"><i class="fa-solid fa-plus"></i></span>
            </button>
          </h2>
          <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Review instructions or contact support if needed.
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
  </div>

  <div class="container">
  
  <div class="table-container">
    <h2 class="my-4">Coding Environment Details</h2>
    <table class="clean-table">
      <thead>
        <tr>
          <th>LANGUAGE</th>
          <th>VERSION</th>
          <th>MEMORY LIMIT (IN MB)</th>
          <th>TIME LIMIT (IN SECONDS)</th>
          <th>LIBRARIES AVAILABLE</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Assembler 32 (Mars 4.5)</td>
          <td>Mars 4.5</td>
          <td>512</td>
          <td>10</td>
          <td></td>
        </tr>
        <tr>
          <td>BASH</td>
          <td>4.3.11</td>
          <td>512</td>
          <td>4</td>
          <td></td>
        </tr>
        <tr>
          <td>C</td>
          <td>gcc 4.8.2, C99 standard</td>
          <td>512</td>
          <td>2</td>
          <td>JSON and Math Lib</td>
        </tr>
        <tr>
          <td>C++</td>
          <td>g++ 4.8.4, C++11 standard</td>
          <td>512</td>
          <td>2</td>
          <td>JSON and Math Lib</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
<div class="container">
<div class="table-container">
<section class="contact-section">
    <div class="contact-container">
      
      <div class="contact-box">
        <div class="contact-icon"><i class="fas fa-id-badge"></i></div>
        <div class="contact-main">support@jmiq.com</div>
        <div class="contact-subtext">Point of contact - Email</div>
      </div>

      <div class="contact-box">
        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
        <div class="contact-main">support@doselect.com</div>
        <div class="contact-subtext">Platform support - Email</div>
      </div>

      <div class="contact-box">
        <div class="contact-icon"><i class="fas fa-phone"></i></div>
        <div class="contact-main">+91 080-47106630</div>
        <div class="contact-subtext">Platform support - Phone</div>
      </div>

    </div>
  </section>
  </div>
  </div>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Replace plus with minus when panel open
    document.querySelectorAll('.accordion-button').forEach(function(btn) {
      btn.addEventListener('click', function() {
        setTimeout(function() {
          document.querySelectorAll('.accordion-button').forEach(function(b) {
            var icon = b.querySelector('.custom-icon i');
            if (!b.classList.contains('collapsed')) {
              icon.classList.remove('fa-plus');
              icon.classList.add('fa-minus');
            } else {
              icon.classList.remove('fa-minus');
              icon.classList.add('fa-plus');
            }
          });
        }, 250);
      });
    });
  </script>
</body>
</html>