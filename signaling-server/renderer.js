const puppeteer = require('puppeteer');
const fs = require('fs');

(async () => {
    const htmlFile = process.argv[2];   // Input HTML file path
    const output = process.argv[3];     // Output PDF file path

    // Read the HTML content
    const html = fs.readFileSync(htmlFile, 'utf8');

    // Launch Chrome
    const browser = await puppeteer.launch({
        headless: "new",
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    const page = await browser.newPage();

    // ✅ Load raw HTML instead of navigating
    await page.setContent(html, {waitUntil: 'networkidle0'});

    // Save as PDF
    await page.pdf({
        path: output,
        format: 'A4',
        printBackground: true
    });

    await browser.close();
})();
