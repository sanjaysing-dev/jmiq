@extends('frontend.layouts.template-master')
@section('content')

<!-- <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Resume - {{ $data['name'] ?? 'User' }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> -->

  <style>
    /* ✅ Button at top-right, excluded from PDF */
    .download-container {
      position: fixed;
      top: 15px;
      right: 20px;
      z-index: 9999;
    }
    .btn-download {
      background: #28a745;
      color: #fff;
      border: none;
      padding: 10px 20px;
      font-size: 14px;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .btn-download:disabled {
      opacity: 0.7;
      cursor: not-allowed;
    }

    /* ✅ Spinner inside button */
    .spinner {
      border: 2px solid #fff;
      border-top: 2px solid transparent;
      border-radius: 50%;
      width: 16px;
      height: 16px;
      animation: spin 0.6s linear infinite;
      display: none;
    }
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* ✅ Make sure resume sticks to top */
    .resume {
      margin-top: 10px !important;
        page-break-inside: avoid; 
    }
  .resume {
  width: 100% !important;
  max-width: 800px; /* keeps A4 ratio */
  margin: 0 auto;
  page-break-inside: avoid; /* prevent text breaking */
}

.resume {
    page-break-before: auto;
    page-break-after: auto;
}


    /* ✅ Hide button in generated PDF */
    @media print {
      .no-print {
        display: none !important;
      }
    }
  </style>



  {{-- Dynamic resume template --}}
  @php 
    $content = $resume_template_detail->content;
    foreach ($data as $key => $value) {
        $content = str_replace('{'.$key.'}', $value, $content);
    }
  @endphp


    {!! $content !!}



  <!-- html2pdf.js -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <script>
  document.addEventListener('DOMContentLoaded', function () {
      const button = document.getElementById('downloadResume');
      const spinner = document.getElementById('spinner');

      button.addEventListener('click', function () {
          const element = document.querySelector('.resume');

          // show spinner
          spinner.style.display = 'inline-block';
          button.disabled = true;

         const opt = {
    margin: [5, 0, 5, 0],
    filename: 'resume-{{ $data["name"] ?? "user" }}.pdf',
    image: { type: 'jpeg', quality: 0.98 },
    html2canvas: { scale: 2, useCORS: true, scrollY: 0 },
    jsPDF: { unit: 'pt', format: 'a4', orientation: 'portrait' },
    pagebreak: { mode: ['avoid-all', 'css', 'legacy'] } // ⚡ ensures full content
};


          html2pdf().set(opt).from(element).save().then(() => {
              // hide spinner after download
              spinner.style.display = 'none';
              button.disabled = false;
          });
      });
  });
  </script>

<!-- </body>
</html> -->
@endsection