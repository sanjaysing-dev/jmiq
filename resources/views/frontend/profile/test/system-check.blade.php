<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Check</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f9f9f9; }
        .sidebar {
            min-height: 100vh;
            background-color: #f0f0f7;
            padding-top: 20px;
        }
        .sidebar .nav-link.active {
            background-color: #4e6ef2;
            color: white !important;
        }
        .card-box {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            position: relative;
            height: 200px;
        }
        .card-box i {
            font-size: 24px;
            color: #4e6ef2;
        }
        .status-icon {
            font-size: 20px;
            color: green;
            display: none;
            margin-top: 5px;
        }
        .loader {
            width: 24px;
            height: 24px;
            border: 3px solid #ddd;
            border-top: 3px solid #4e6ef2;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 8px auto 0 auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .hidden { display: none; }
        .btn-primary { background-color: #4e6ef2; border: none; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link active" href="#" id="system-check-tab">System Checks</a></li>
                <li class="nav-item"><a class="nav-link" href="#" id="declaration-tab">Declaration</a></li>
                <li class="nav-item"><a class="nav-link" href="#" id="environment-tab">Environment Setup</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-5">

            <!-- ✅ System Check Section -->
            <div id="system-check-section">
                <h4>You're about to start this assessment</h4>
                <div class="row mt-4 g-4">
                    
                    <!-- System Time -->
                    <div class="col-md-3">
                        <div class="card-box">
                            <i class="bi bi-clock"></i>
                            <h6 class="mt-2">System Time</h6>
                            <div id="system-time">Checking...</div>
                            <div class="loader" id="loader-time"></div>
                            <div class="status-icon" id="tick-time">✔️</div>
                        </div>
                    </div>

                    <!-- Internet Speed -->
                    <div class="col-md-3">
                        <div class="card-box">
                            <i class="bi bi-wifi"></i>
                            <h6 class="mt-2">Internet Speed</h6>
                            <div id="internet-speed">Testing...</div>
                            <div class="loader" id="loader-speed"></div>
                            <div class="status-icon" id="tick-speed">✔️</div>
                        </div>
                    </div>

                    <!-- OS -->
                    <div class="col-md-3">
                        <div class="card-box">
                            <i class="bi bi-laptop"></i>
                            <h6 class="mt-2">Operating System</h6>
                            <div id="os-name">Detecting...</div>
                            <div class="loader" id="loader-os"></div>
                            <div class="status-icon" id="tick-os">✔️</div>
                        </div>
                    </div>

                    <!-- Browser -->
                    <div class="col-md-3">
                        <div class="card-box">
                            <i class="bi bi-globe2"></i>
                            <h6 class="mt-2">Browser</h6>
                            <div id="browser-name">Detecting...</div>
                            <div class="loader" id="loader-browser"></div>
                            <div class="status-icon" id="tick-browser">✔️</div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <button class="btn btn-primary" id="go-declaration">Next</button>
                </div>
            </div>

            <!-- ✅ Declaration Section -->
            <div id="declaration-section" class="hidden">
                <h4>Declaration</h4>
                <p class="text-muted">Please confirm the following before proceeding with the test:</p>

                <form id="declaration-form">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="dec1" required>
                        <label class="form-check-label" for="dec1">
                            I confirm that I am the rightful candidate for this assessment.
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="dec2" required>
                        <label class="form-check-label" for="dec2">
                            I will not use any unfair means during the assessment.
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="dec3" required>
                        <label class="form-check-label" for="dec3">
                            I understand that violating instructions may lead to disqualification.
                        </label>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" id="back-system">Previous</button>
                        <button type="submit" class="btn btn-success">Proceed</button>
                    </div>
                </form>
            </div>

            <!-- ✅ Environment Setup Section -->
            <div id="environment-section" class="hidden">
                <h4>You're about to start this assessment:</h4>
                <div class="mt-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <span>Your environment is ready.</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <span>Provisioning servers for the test.</span>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <button class="btn btn-secondary" id="back-declaration">Previous</button>
                    <button class="btn btn-primary" id="proceed-assessment">▶ Proceed to Assessment</button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- JS Logic -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Helper: Simulate async checks
    function completeCheck(loaderId, tickId, delay = 1500) {
        setTimeout(() => {
            document.getElementById(loaderId).style.display = "none";
            document.getElementById(tickId).style.display = "block";
        }, delay);
    }

    // ====== System Time ======
    const now = new Date();
    document.getElementById('system-time').innerText = now.toDateString() + ' ' + now.toLocaleTimeString();
    completeCheck("loader-time", "tick-time", 1000);

    // ====== OS Detection ======
    const platform = navigator.platform;
    let os = 'Unknown';
    if (platform.includes('Win')) os = 'Windows';
    else if (platform.includes('Mac')) os = 'macOS';
    else if (platform.includes('Linux')) os = 'Linux';
    else if (/Android/.test(navigator.userAgent)) os = 'Android';
    else if (/iPhone|iPad|iPod/.test(navigator.userAgent)) os = 'iOS';
    document.getElementById('os-name').innerText = os;
    completeCheck("loader-os", "tick-os", 1200);

    // ====== Browser Detection ======
    const ua = navigator.userAgent;
    let browser = 'Unknown';
    if (ua.includes("Chrome")) browser = "Chrome";
    else if (ua.includes("Firefox")) browser = "Firefox";
    else if (ua.includes("Safari") && !ua.includes("Chrome")) browser = "Safari";
    else if (ua.includes("Edge")) browser = "Edge";
    document.getElementById('browser-name').innerText = browser;
    completeCheck("loader-browser", "tick-browser", 1300);

    // ====== Internet Speed ======
    function testSpeed() {
        const img = new Image();
        const startTime = new Date().getTime();
        const cacheBuster = "?nnn=" + startTime;
        const imageSize = 5242880 * 8;
        img.onload = function () {
            const endTime = new Date().getTime();
            const duration = (endTime - startTime) / 1000;
            const speed = (imageSize / duration / 1024 / 1024).toFixed(2);
            document.getElementById('internet-speed').innerText = speed + ' Mbps';
            completeCheck("loader-speed", "tick-speed", 300);
        };
        img.onerror = function () {
            document.getElementById('internet-speed').innerText = "Error";
            document.getElementById('loader-speed').style.display = "none";
        };
        img.src = "https://upload.wikimedia.org/wikipedia/commons/3/3f/Fronalpstock_big.jpg" + cacheBuster;
    }
    testSpeed();

    // ====== Navigation Logic ======
    const tabs = {
        system: document.getElementById("system-check-section"),
        declaration: document.getElementById("declaration-section"),
        environment: document.getElementById("environment-section")
    };
    const navLinks = {
        system: document.getElementById("system-check-tab"),
        declaration: document.getElementById("declaration-tab"),
        environment: document.getElementById("environment-tab")
    };

    function showSection(section) {
        Object.values(tabs).forEach(div => div.classList.add("hidden"));
        Object.values(navLinks).forEach(link => link.classList.remove("active"));
        tabs[section].classList.remove("hidden");
        navLinks[section].classList.add("active");
    }

    document.getElementById("go-declaration").addEventListener("click", () => showSection("declaration"));
    document.getElementById("back-system").addEventListener("click", () => showSection("system"));
    document.getElementById("back-declaration").addEventListener("click", () => showSection("declaration"));

    document.getElementById("declaration-form").addEventListener("submit", function(e) {
        e.preventDefault();
        showSection("environment");
    });

    // ✅ Proceed to actual assessment
    document.getElementById("proceed-assessment").addEventListener("click", function() {
        window.location.href = "{{ url('test/'.$testId.'/start-assessment') }}";
    });

    // Sidebar clicks
    navLinks.system.addEventListener("click", () => showSection("system"));
    navLinks.declaration.addEventListener("click", () => showSection("declaration"));
    navLinks.environment.addEventListener("click", () => showSection("environment"));
});
</script>
</body>
</html>
