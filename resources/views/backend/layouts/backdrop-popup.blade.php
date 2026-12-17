<link rel="stylesheet" href="https://unpkg.com/hopscotch/dist/css/hopscotch.min.css">
<link rel="stylesheet" href="https://unpkg.com/hopscotch/dist/css/hopscotch.min.css">
<script src="https://unpkg.com/hopscotch/dist/js/hopscotch.min.js"></script>
<link rel="stylesheet" href="{{ static_asset('frontend/css/backdrop.css') }}?v={{ time() }}">
<div class="hopscotch-overlay"></div>

<!-- Backdrop Section -->
<div class="backdrop-section">
  <ul id="menu">
    <li id="step1">First</li>
    <li id="step2">Second</li>
    <li id="step3">Third</li>
    <li id="step4">Fourth</li>
    <li id="step5">Fifth</li>
  </ul>
  <div class="contentBox">
    <p id="step6">Well here we are at the end of the tour. Did you enjoy it?</p>
  </div>
</div>

<script>
  const tour = {
    id: "simple-centered-tour",
    showCloseButton: false,
    steps: [
      {
        title: "Welcome to JustMyIQ",
        content: "Your career journey starts here — where opportunity meets preparation. You’re now part of a smart platform built to help you grow, achieve, and shine.",
        target: 'step1',
        placement: 'bottom', 
        showPrevButton: false,
        showCTAButton: true,
        ctaLabel: 'Skip',
        onCTA: function() {
          //hopscotch.showStep(3);
          document.querySelector('.hopscotch-overlay').style.display = 'none';
          hopscotch.endTour(); 
        }
      },
      {
        title: "Interactive Tests & Assessments",
        content: "Here you can create, practice, or attempt tests based on your enrolled courses. Analyze your performance and track improvements with instant results and detailed feedback.",
        target: 'step2',
        placement: 'bottom', 
        showPrevButton: true,
      },
      {
        title: "Achieve 360 Features",
        content: "Explore various skill-based and academic courses designed to boost your knowledge. Each course includes video lessons, assignments, and progress tracking tools to help you achieve your goals.",

        target: 'step3',
        placement: 'bottom',
        showPrevButton: true,
      },
      {
        title: "Notifications & Class Updates",
        content: "Stay updated with important alerts, upcoming class reminders, and announcements. All notifications appear here so you never miss an update.",
        target: 'step4',
        placement: 'bottom', 
        showPrevButton: true,
        
      },
      {
        title: "Notifications & Class Updates",
        content: "Stay updated with important alerts, upcoming class reminders, and announcements. All notifications appear here so you never miss an update.",
        target: 'step5',
        placement: 'bottom', 
        showPrevButton: true,
        onNext: function() {
          document.querySelector('.hopscotch-overlay').style.display = 'none';
        }
      }
    ],
    onStart: function() {
      document.querySelector('.hopscotch-overlay').style.display = 'block';
    },
    onEnd: function() {
      document.querySelector('.hopscotch-overlay').style.display = 'none';
    }
  };
  
  
  const jobseekerTour = {
  id: "career360-jobseeker-tour",
  showCloseButton: false,
  steps: [
    {
      title: "Welcome to JustMyIQ",
      content: "Your career journey starts here — where opportunity meets preparation. You’re now part of a smart platform built to help you grow, achieve, and shine.",
      target: 'step1',
      placement: 'bottom',
      showPrevButton: false,
      showCTAButton: true,
      ctaLabel: 'Skip',
      onCTA: function() {
        document.querySelector('.hopscotch-overlay').style.display = 'none';
        hopscotch.endTour();
      }
    },
    {
      title: "Edit Profile message, </br>Keep Your Profile Updated!",
      content: "Your profile is your first impression — make it shine</br>Quickly update your: Personal Details, Introduction Video, Profile Photo, Resume </br> A complete and updated profile helps you get noticed by recruiters faster",
      target: 'step2',
      placement: 'left',
      showPrevButton: true,
      showCTAButton: true,
      ctaLabel: 'Skip',
      onCTA: function() {
        document.querySelector('.hopscotch-overlay').style.display = 'none';
        hopscotch.endTour();
      }
    },
    {
      title: "Ask Expert — Get the Right Guidance!",
      content: "Have questions about your career, studies, or job preparation? You’re not alone!</br>Talk to Real Experts – Get advice from professionals who already have experience in your field.</br>Chat with AI Assistant – Instantly get smart, reliable answers anytime you need.",
      target: 'step3',
      placement: 'left',
      showPrevButton: true,
      showCTAButton: true,
      ctaLabel: 'Skip',
      onCTA: function() {
        document.querySelector('.hopscotch-overlay').style.display = 'none';
        hopscotch.endTour();
      }
    },
    {
      title: "Career 360 Overview",
      content: "Career 360 is your personal career growth platform — designed to help you enhance your professional skills and increase your employability. It brings together courses, skill development tools, and personalized job opportunities — all in one place.",
      target: 'step4',
      placement: 'left',
      showPrevButton: true,
      showCTAButton: true,
      ctaLabel: 'Skip',
      onCTA: function() {
        document.querySelector('.hopscotch-overlay').style.display = 'none';
        hopscotch.endTour();
      }
    },
    {
      title: "Achieve 360 – Your Complete Learning & Performance Hub!",
      content: "Prepare for success with our integrated video interview practice tool and professional resume builder. Create a digital resume with a video introduction and choose from various premium templates that make you stand out to recruiters.",
      target: 'step5',
      placement: 'left',
      showPrevButton: true,
      showCTAButton: false,
      onNext: function() {
        document.querySelector('.hopscotch-overlay').style.display = 'none';
        hopscotch.endTour();
      }
    }
  ],
  onStart: function() { console.log('the function start');
    document.querySelector('.hopscotch-overlay').style.display = 'block';
  },
  onEnd: function() {
    document.querySelector('.hopscotch-overlay').style.display = 'none';
  }
};

const companyTour = {
  id: "company-doselect-tour",
  showCloseButton: false,
  steps: [
    {
      title: "DoSelect Overview",
      content: "Welcome to the DoSelect module! Here you can manage the entire testing process — from creating and scheduling tests to inviting candidates and reviewing submissions. This section helps streamline technical and aptitude assessments within your company.",
      target: 'step1', 
      placement: 'bottom',
      showPrevButton: false,
      showCTAButton: true,
      ctaLabel: 'Skip',
      onCTA: function() {
        document.querySelector('.hopscotch-overlay').style.display = 'none';
        hopscotch.endTour();
      }
    },
    {
      title: "Create and Manage Tests",
      content: "You can create new tests and configure details such as test name, duration, and schedule. Manage your tests by archiving, canceling, or updating them as required. Invite candidates to participate, resend invitations, or delete them anytime — giving you full control over your test sessions.",
      target: 'step2', 
      placement: 'bottom',
      showPrevButton: true,
      showCTAButton: true,
      ctaLabel: 'Skip',
      onCTA: function() {
        document.querySelector('.hopscotch-overlay').style.display = 'none';
        hopscotch.endTour();
      }
    },
    {
      title: "Add Sections and Questions",
      content: "Enhance your tests by adding multiple sections and problems. Each section can include various types of questions. Add categories, technologies, and options with correct answers. You can also edit or update questions to fine-tune your assessments anytime.",
      target: 'step3', 
      placement: 'bottom',
      showPrevButton: true,
      showCTAButton: true,
      ctaLabel: 'Skip',
      onCTA: function() {
        document.querySelector('.hopscotch-overlay').style.display = 'none';
        hopscotch.endTour();
      }
    },
    {
      title: "Upload and Generate Questions",
      content: "Save time by uploading multiple questions through the Upload CSV feature — each with options and correct answers. Or, use the powerful AI Question Generator to automatically create intelligent, relevant questions and store them directly in your database.",
      target: 'step4', 
      placement: 'bottom',
      showPrevButton: true,
      showCTAButton: false,
      onNext: function() {
        document.querySelector('.hopscotch-overlay').style.display = 'none';
        hopscotch.endTour();
      }
    }
  ],
  onStart: function() {
    document.querySelector('.hopscotch-overlay').style.display = 'block';
  },
  onEnd: function() {
    document.querySelector('.hopscotch-overlay').style.display = 'none';
  }
};

const studentTour = {
  id: "student-test-tour",
  showCloseButton: false,
  steps: [
    {
      title: "Welcome to Your IQ Test",
      content: "This is a specially designed IQ and skill assessment test. It helps you evaluate your analytical, logical, and reasoning abilities through a set of engaging questions. You can attempt this test to measure your aptitude and improve your overall performance.",
      target: 'step1', 
      placement: 'bottom',
      showPrevButton: false,
      showCTAButton: true,
      ctaLabel: 'Skip',
      onCTA: function() {
        document.querySelector('.hopscotch-overlay').style.display = 'none';
        hopscotch.endTour();
      }
    },
    {
      title: "Different Types of Questions",
      content: "The test contains a mix of question formats — Multiple Choice, True/False, and Short Answers. Each question is crafted according to industry standards, allowing you to showcase both speed and accuracy while solving real-world problem scenarios.",
      target: 'step2', 
      placement: 'bottom',
      showPrevButton: true,
      showCTAButton: true,
      ctaLabel: 'Skip',
      onCTA: function() {
        document.querySelector('.hopscotch-overlay').style.display = 'none';
        hopscotch.endTour();
      }
    },
    {
      title: "How to Attempt the Test",
      content: "Once your invitation is received, simply enter your name and click <b>Proceed</b> to start. Each test has a fixed duration — make sure to complete all questions before time runs out. Focus on accuracy and avoid skipping too many questions!",
      target: 'step3', 
      placement: 'bottom',
      showPrevButton: true,
      showCTAButton: true,
      ctaLabel: 'Skip',
      onCTA: function() {
        document.querySelector('.hopscotch-overlay').style.display = 'none';
        hopscotch.endTour();
      }
    },
    {
      title: "Test Results and Feedback",
      content: "After completion, your test will be evaluated automatically. You’ll receive your score and performance feedback soon. The result includes accuracy insights and topic-wise feedback — helping you boost your IQ, strengthen weak areas, and prepare for future opportunities.",
      target: 'step4', // Example: near the test summary or time display area
      placement: 'bottom',
      showPrevButton: true,
      showCTAButton: false,
      onNext: function() {
        document.querySelector('.hopscotch-overlay').style.display = 'none';
        hopscotch.endTour();
      }
    }
  ],
  onStart: function() {
    document.querySelector('.hopscotch-overlay').style.display = 'block';
  },
  onEnd: function() {
    document.querySelector('.hopscotch-overlay').style.display = 'none';
  }
};


const userEducation = "{{ auth()->user()->education ?? '' }}";
console.log('userEducation', userEducation);

document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.querySelector('.hopscotch-overlay');
    if (!overlay) return;

    const currentUrl = window.location.href;
    const baseUrl = window.location.origin;

    const tutorialKey = `tutorial_shown_${userEducation}`;

    if (localStorage.getItem(tutorialKey)) {
        console.log("Tutorial already shown for:", userEducation);
        return; 
    }

    if (userEducation === 'jobseeker') {
        hopscotch.startTour(jobseekerTour);
        localStorage.setItem(tutorialKey, true);
    } 
    else if (userEducation === 'student') {
        const testTakePattern = new RegExp(`${baseUrl}/test/\\d+/take`);

        if (testTakePattern.test(currentUrl)) {
            hopscotch.startTour(studentTour);
        } else {
            hopscotch.startTour(tour);
        }

        localStorage.setItem(tutorialKey, true);
    } 
    else if (userEducation === 'company') {
        hopscotch.startTour(companyTour);
        localStorage.setItem(tutorialKey, true);
    } 
    else {
        console.log('No tour available for this user type.');
    }
});



    document.addEventListener('DOMContentLoaded', function() {
        const studentTutorial = document.getElementById('startTutorialStudent');
        const jobseekerTutorial = document.getElementById('startTutorialJobseeker');
        const companyTutorial = document.getElementById('startTutorialCompany');
        const viewTutorial = document.getElementById('startTutorial');
        const viewTestTutorial = document.getElementById('startTutorialTest');

        if (studentTutorial) {
            studentTutorial.addEventListener('click', function() {
            hopscotch.startTour(tour);
            });
        }

        if (jobseekerTutorial) {
            jobseekerTutorial.addEventListener('click', function() {
            hopscotch.startTour(jobseekerTour);
            });
        }

        if (companyTutorial) {
            companyTutorial.addEventListener('click', function() {
            hopscotch.startTour(companyTour);
            });
        }
        if (viewTutorial) {
            viewTutorial.addEventListener('click', function() {
            hopscotch.startTour(tour);
            });
        }
        if (viewTestTutorial) {
            viewTestTutorial.addEventListener('click', function() {
            hopscotch.startTour(studentTour);
            });
        }
    });
hopscotch.listen('show', function() {
  const curr = hopscotch.getCurrStepNum();
  const tour = hopscotch.getCurrTour();
  const step = tour.steps[curr];
  const bubble = document.querySelector('.hopscotch-bubble');

  // Remove old centering (if any)
  bubble.classList.remove('centered-step');

  // ✅ Only Step 1 will be centered
  if (step.target === 'step1') {
    bubble.classList.add('centered-step');
  } else {
    // Scroll next steps into view normally
    const el = document.getElementById(step.target);
    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
});

</script>