document.addEventListener('DOMContentLoaded', function () {
    // Set system time
    const now = new Date();
    document.getElementById('system-time').innerText = now.toDateString() + ' ' + now.toLocaleTimeString();

    // Detect OS
    const platform = navigator.platform;
    let os = 'Unknown';
    if (platform.includes('Win')) os = 'Windows';
    else if (platform.includes('Mac')) os = 'macOS';
    else if (platform.includes('Linux')) os = 'Linux';
    else if (/Android/.test(navigator.userAgent)) os = 'Android';
    else if (/iPhone|iPad|iPod/.test(navigator.userAgent)) os = 'iOS';
    document.getElementById('os-name').innerText = os;

    // Detect browser
    const ua = navigator.userAgent;
    let browser = 'Unknown';
    if (ua.includes("Chrome")) browser = "Chrome";
    else if (ua.includes("Firefox")) browser = "Firefox";
    else if (ua.includes("Safari") && !ua.includes("Chrome")) browser = "Safari";
    else if (ua.includes("Edge")) browser = "Edge";
    document.getElementById('browser-name').innerText = browser;

    // Internet speed test (basic)
    function testSpeed() {
        const img = new Image();
        const startTime = new Date().getTime();
        const cacheBuster = "?nnn=" + startTime;
        const imageSize = 5242880 * 8; // 5MB in bits
        img.onload = function () {
            const endTime = new Date().getTime();
            const duration = (endTime - startTime) / 1000;
            const speed = (imageSize / duration / 1024 / 1024).toFixed(2); // in Mbps
            document.getElementById('internet-speed').innerText = speed + ' Mbps';
        };
        img.onerror = function () {
            document.getElementById('internet-speed').innerText = "Error";
            document.getElementById('speed-status').innerText = "❌";
        };
        img.src = "https://upload.wikimedia.org/wikipedia/commons/3/3f/Fronalpstock_big.jpg" + cacheBuster;
    }

    testSpeed();
});
