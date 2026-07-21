# Global Bridge SBLC Advisory - Pure PHP & HTML Website

This directory contains a complete, 100% self-contained website built in **pure PHP, HTML, CSS (Tailwind via CDN), and vanilla ES6 JavaScript**.

---

## 🚀 Important: Why did you see a blank page on your local computer?

If you double-clicked the `index.php` file directly in your web browser (or ran it using a static-only web server like VS Code "Live Server" or Python `http.server`), the page will appear blank or fail to load. This is because **web browsers cannot execute PHP code directly**. 

When a browser reads PHP code (`<?php ... ?>`) without a PHP server, it treats the code as invalid HTML tags and hides them, and the JavaScript code crashes on syntax errors when encountering the `<` symbol of `<?php`.

### To solve this, we have provided two ways to run the website locally:

### Option A: Static Client Mode (Instant Preview - No PHP needed)
We have created a dedicated **`index.html`** file in the same directory.
1. Simply double-click on **`index.html`** to open it in any web browser, OR serve it with your favorite static server (like VS Code Live Server).
2. It will load instantly, beautifully, and is 100% functional (all calculators, ledgers, and simulators run completely client-side!).
3. If you type in the AI Chat Advisor or SWIFT Draft builder, it will automatically fall back to an elegant client-side smart simulator.

### Option B: PHP Dynamic Mode (With Live Gemini API support)
To use the full PHP capabilities including the secure Gemini AI chat proxy and dynamic SWIFT spec generator, you must run it with a **PHP-enabled server**:
1. **PHP Built-in Server (Easiest)**: Open your terminal, navigate to the folder, and run:
   ```bash
   php -S localhost:8000
   ```
   Then open your browser and visit: `http://localhost:8000`
2. **Local Suite (XAMPP / MAMP / WampServer)**: Copy the entire folder into your local root (e.g. `htdocs` for XAMPP) and open it through `http://localhost/php-project/index.php`.

---

## ## Features Included

1. **Full Responsive Corporate Portal**: Standard layout, trust verification logs, team listings, and compliance checklists.
2. **Interactive Cost & Collateral Estimator**: Client-side instant recalculations with custom risk tiering and pro-rata tenor calculations.
3. **SWIFT MT760 Draft Builder**: Dynamic parameter-driven generator communicating with a clean backend endpoint.
4. **Secure AI Compliance Advisor**: Interactive chat box utilizing Gemini API client-side with complete server-side API proxy.
5. **Real-time Certificate Ledger Verification**: Direct searching of SBLC escrow references.

---

## File Structure
```text
├── index.html            # Static preview page (100% functional with zero server configuration)
├── index.php             # Core PHP landing page with corporate trust assets, calculators, and modals
└── api/
    ├── chat.php          # PHP backend proxy with cURL to call Gemini chat endpoints securely
    └── draft.php         # PHP backend proxy for advanced SWIFT MT760 spec rendering
```

### Configure Gemini AI API Key (Optional)
To activate the live Gemini 3.5-Flash compliance advisor and draft builder on a real hosting environment:
- **Option 1**: Define a system environment variable named `GEMINI_API_KEY` on your hosting server dashboard.
- **Option 2**: Alternatively, open `api/chat.php` and `api/draft.php` and paste your Gemini API key in the fallback line:
  ```php
  $api_key = "YOUR_GEMINI_API_KEY_HERE";
  ```

---

## Technical Standards Adhered To:
- **Styling**: Tailwind CSS v3 utility classes loaded directly via robust CDN (no Node compilation steps or NPM dependencies needed in production).
- **Standards**: Formulated strictly around International Chamber of Commerce (ICC) rules: **URDG 758** (Demand Guarantees), **UCP 600** (Documentary Credits), and **ISP98** (International Standby Practices).
- **Security**: Full sanitization of applicant, beneficiary, and currency values with no raw output or browser-exposed API secrets.
