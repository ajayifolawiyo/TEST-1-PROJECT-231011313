<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cost & Collateral Estimator - Global Bridge SBLC Advisory</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }
        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen selection:bg-amber-100">

    <!-- Security top banner -->
    <div class="bg-[#111827] text-gray-300 text-xs py-2 px-4 border-b border-gray-800">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center space-y-1.5 md:space-y-0">
            <div class="flex flex-wrap justify-center items-center gap-3">
                <span class="flex items-center text-emerald-400 font-medium">
                    <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                    Secure AES-256 SSL Encrypted
                </span>
                <span class="hidden sm:inline text-gray-600">|</span>
                <span>UK Registered Corporate Number: <strong>#12498214</strong></span>
                <span class="hidden sm:inline text-gray-600">|</span>
                <span>FCA Broker Record: <strong>#928124</strong></span>
            </div>
            <div class="flex items-center space-x-2 text-gray-400">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>London Desk Active</span>
            </div>
        </div>
    </div>

    <!-- Corporate Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
            <div class="flex items-center space-x-3.5">
                <div class="bg-[#1E293B] p-2 rounded-lg border-2 border-amber-500">
                    <span class="text-amber-500 font-display font-extrabold text-xl tracking-tight">GB</span>
                </div>
                <div>
                    <h1 class="font-display font-bold text-lg text-[#1E293B] tracking-tight leading-tight">
                        GLOBAL BRIDGE <span class="text-amber-600">SBLC</span> ADVISORY
                    </h1>
                    <p class="text-[10px] text-gray-500 tracking-widest font-mono">STRUCTURED FINANCE ADVISORY</p>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <div class="hidden lg:block text-right text-xs">
                    <p class="text-gray-400">Underwriting Registry</p>
                    <p class="font-mono font-medium">compliance@globalbridgesblc.com</p>
                </div>
                <span class="bg-amber-50 text-amber-800 border border-amber-200 px-3 py-1.5 rounded-full text-xs font-medium flex items-center">
                    <svg class="w-4 h-4 mr-1 text-amber-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2H7a1 1 0 100-2h.01zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path></svg>
                    UCP 600 / URDG 758 Compliant
                </span>
            </div>
        </div>
    </header>

    <!-- Navigation Hub -->
    <nav class="bg-[#1E293B] text-white sticky top-0 z-20 shadow-md">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between">
            <div class="flex space-x-6 text-sm py-3 font-medium overflow-x-auto items-center">
                <a href="index.php" class="hover:text-amber-400 transition-colors flex items-center space-x-1 shrink-0 text-gray-300">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Home</span>
                </a>
                <a href="about.php" class="hover:text-amber-400 text-gray-300 transition-colors shrink-0">About Us</a>
                
                <!-- Tools Dropdown -->
                <div class="relative group py-1.5 shrink-0">
                    <button onclick="toggleToolsDropdown(event)" class="flex items-center space-x-1 text-amber-400 font-semibold transition-colors focus:outline-none py-1.5">
                        <span>Tools</span>
                        <svg class="w-3.5 h-3.5 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <!-- Dropdown list -->
                    <div id="toolsDropdown" class="absolute left-0 top-full mt-1 w-64 bg-[#1E293B] border border-gray-700 rounded-lg shadow-xl py-2 hidden group-hover:block hover:block z-50">
                        <a href="index.php" onclick="closeToolsDropdown()" class="block px-4 py-2 hover:bg-gray-800 hover:text-amber-400 text-gray-300 transition-colors">SBLC Intelligence</a>
                        <a href="estimator.php" onclick="closeToolsDropdown()" class="block px-4 py-2 hover:bg-gray-800 hover:text-amber-400 text-amber-400 font-semibold transition-colors">Cost & Collateral Estimator</a>
                        <a href="draft_builder.php" onclick="closeToolsDropdown()" class="block px-4 py-2 hover:bg-gray-800 hover:text-amber-400 text-gray-300 transition-colors">SWIFT MT760 Draft Builder</a>
                        <a href="advisor.php" onclick="closeToolsDropdown()" class="block px-4 py-2 hover:bg-gray-800 hover:text-amber-400 text-gray-300 transition-colors">AI Trade Compliance Desk</a>
                        <a href="registry.php" onclick="closeToolsDropdown()" class="block px-4 py-2 hover:bg-gray-800 hover:text-amber-400 text-gray-300 transition-colors">Trust & Compliance Hub</a>
                    </div>
                </div>

                <a href="testimonials.php" class="hover:text-amber-400 text-gray-300 transition-colors shrink-0">Clients Testimonials</a>
                <a href="contact.php" class="hover:text-amber-400 text-gray-300 transition-colors shrink-0">Contact Form</a>
            </div>
            <div class="hidden md:flex items-center text-xs text-gray-400 space-x-2 shrink-0">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Active Secure Session</span>
            </div>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-8 space-y-12">

        <!-- SECTION 2: COST & COLLATERAL CALCULATOR -->
        <section class="bg-white rounded-xl border border-gray-200 p-6 md:p-8 space-y-6">
            <div class="border-b pb-4">
                <h3 class="font-display font-bold text-xl text-[#1E293B]">Cost & Collateral Underwriting Estimator</h3>
                <p class="text-xs text-gray-500">Formulate and calculate pro-rata structuring fees and collateral allocation based on risk parameters.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Inputs -->
                <div class="lg:col-span-2 space-y-6">
                    <div>
                        <label class="text-xs font-semibold text-gray-700 block mb-2">Instrument Face Value (USD equivalent)</label>
                        <input type="range" id="faceValue" min="500000" max="20000000" step="250000" value="5000000" class="w-full accent-amber-600">
                        <div class="flex justify-between font-mono text-[10px] text-gray-400 mt-1">
                            <span>$500,000</span>
                            <span id="faceValueLabel" class="text-amber-700 font-bold">$5,000,000</span>
                            <span>$20,000,000+</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-xs font-semibold text-gray-700 block mb-2">Underwritten Collateral (%)</label>
                            <input type="range" id="collateralPercent" min="10" max="100" step="5" value="30" class="w-full accent-amber-600">
                            <div class="flex justify-between font-mono text-[10px] text-gray-400 mt-1">
                                <span>10% (High Credit Review)</span>
                                <span id="collateralLabel" class="text-amber-700 font-bold">30%</span>
                                <span>100% (Fully Cash Backed)</span>
                            </div>
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-gray-700 block mb-2">Tenor Length (Months)</label>
                            <select id="tenor" class="w-full text-xs border border-gray-300 rounded p-2 focus:border-amber-500 bg-white">
                                <option value="3">3 Months (Short Term Bridge)</option>
                                <option value="6">6 Months</option>
                                <option value="12" selected>12 Months (Standard Trade Cycle)</option>
                                <option value="24">24 Months (Capital Project Bond)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-gray-700 block mb-2">Applicant Risk Tier</label>
                        <div class="grid grid-cols-3 gap-3">
                            <label class="border p-3 rounded text-center cursor-pointer hover:bg-gray-50 block">
                                <input type="radio" name="risk" value="Low" class="mr-1 accent-amber-600">
                                <span class="text-xs font-medium text-gray-700">Low Risk Profile</span>
                            </label>
                            <label class="border p-3 rounded text-center cursor-pointer hover:bg-gray-50 bg-amber-50/20 border-amber-500 block">
                                <input type="radio" name="risk" value="Medium" checked class="mr-1 accent-amber-600">
                                <span class="text-xs font-medium text-gray-700">Medium Risk Profile</span>
                            </label>
                            <label class="border p-3 rounded text-center cursor-pointer hover:bg-gray-50 block">
                                <input type="radio" name="risk" value="High" class="mr-1 accent-amber-600">
                                <span class="text-xs font-medium text-gray-700">High Risk Profile</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Live Results Terminal -->
                <div class="bg-[#1E293B] text-white p-6 rounded-xl border-2 border-amber-500 space-y-4">
                    <h4 class="font-display font-semibold text-amber-400 border-b border-gray-700 pb-2">Estimated Underwriting Fees</h4>
                    
                    <div class="space-y-2.5 font-mono text-xs">
                        <div class="flex justify-between">
                          <span class="text-gray-400">Advisory & Structuring:</span>
                          <span id="structuringFeeText">$0</span>
                        </div>
                        <div class="flex justify-between">
                          <span class="text-gray-400">SWIFT Transmission:</span>
                          <span>$850</span>
                        </div>
                        <div class="flex justify-between">
                          <span class="text-gray-400">Legal Audit & compliance:</span>
                          <span id="legalFeeText">$2,500</span>
                        </div>
                        <hr class="border-gray-700">
                        <div class="flex justify-between text-sm text-amber-300 font-bold">
                          <span>Total Advisory Fee:</span>
                          <span id="totalFeeText">$0</span>
                        </div>
                        <div class="flex justify-between text-[11px] text-gray-400">
                          <span>Effective Rate (P.A.):</span>
                          <span id="effectiveRateText">1.250%</span>
                        </div>
                    </div>

                    <div class="bg-[#111827] p-3 rounded border border-gray-800 text-xs">
                        <span class="text-gray-400 block mb-1">Required Escrow Security:</span>
                        <strong class="text-lg text-white font-display" id="requiredCollateralText">$0</strong>
                    </div>

                    <p class="text-[10px] text-gray-400 leading-relaxed">
                        * All estimations are binding upon complete document audit and formal KYC registration under AML guidelines.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <!-- Global Footer with policies -->
    <footer class="bg-[#1E293B] text-gray-400 text-xs py-10 mt-auto border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="space-y-3">
                <h4 class="text-white font-display font-bold text-sm">GLOBAL BRIDGE SBLC</h4>
                <p class="text-gray-500 leading-relaxed">
                    Corporate Trade Advisory Group.<br>
                    Providing legal, risk, and structural underwriting services for global shipping, commodities, and industrial developments.
                </p>
            </div>
            <div class="space-y-2">
                <h4 class="text-white font-semibold">Active Regulations</h4>
                <p class="text-gray-500 leading-normal">
                    • Uniform Rules for Demand Guarantees (URDG 758)<br>
                    • International Standby Practices (ISP98)<br>
                    • Uniform Customs & Practice (UCP 600)
                </p>
            </div>
            <div class="space-y-2">
                <h4 class="text-white font-semibold">Legal Entities</h4>
                <p class="text-gray-500 leading-normal">
                    Office Registered Address:<br>
                    24 Lombard Street, London, EC3V 9AJ, UK<br>
                    Company Number: #12498214
                </p>
            </div>
            <div class="space-y-3">
                <h4 class="text-white font-semibold">Compliance Statements</h4>
                <div class="space-y-2 text-[10px] text-gray-500 leading-relaxed">
                    <p>
                        We operate as a trade structuring consultant and advisory broker, working directly with licensed commercial banking institutions to execute transmissions.
                    </p>
                    <p>
                        <a href="javascript:showPolicy('privacy')" class="underline hover:text-amber-400">Privacy Policy</a> | 
                        <a href="javascript:showPolicy('terms')" class="underline hover:text-amber-400">Terms of Advisory Services</a> | 
                        <a href="javascript:showPolicy('refund')" class="underline hover:text-amber-400">Refund Statement</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Vanilla Javascript Logic -->
    <script>
        // Policies Modal simulation
        function showPolicy(type) {
            if (type === 'privacy') {
                alert("Global Bridge Privacy & KYC Policy:\n\nWe strictly secure corporate identity, business registration, and underlying contracts under standard UK Data Protection Directives. We never lease, trade, or share SBLC parameters with third-party networks without the explicit, authorized consent of both applicant and beneficiary banks.");
            } else if (type === 'terms') {
                alert("Global Bridge Terms of Advisory:\n\nOur consultancy specializes in document preparation, risk structuring, and underwriting review for standby guarantees. We are not a clearing bank. Final swift parameters are subject to issuing bank approval, compliance clearance, and collateral pledge fulfillment.");
            } else {
                alert("Refund & Advisory Fee Policy:\n\nAdvisory, legal analysis, and corporate AML screening fees are earned upon initiation of document drafting and are non-refundable once drafts are lock-submitted. SWIFT MT760 transmission fees are non-refundable upon final carrier routing.");
            }
        }

        // Tools Dropdown Controls
        function toggleToolsDropdown(e) {
            e.stopPropagation();
            const dropdown = document.getElementById('toolsDropdown');
            dropdown.classList.toggle('hidden');
        }
        function closeToolsDropdown() {
            const dropdown = document.getElementById('toolsDropdown');
            dropdown.classList.add('hidden');
        }
        document.addEventListener('click', function() {
            closeToolsDropdown();
        });

        // Interactive Calculator
        function calculateFees() {
            const faceValue = parseFloat(document.getElementById('faceValue').value);
            const collateralPercent = parseFloat(document.getElementById('collateralPercent').value);
            const tenorMonths = parseInt(document.getElementById('tenor').value);
            const risk = document.querySelector('input[name="risk"]:checked').value;

            // Display labels
            document.getElementById('faceValueLabel').innerText = '$' + faceValue.toLocaleString();
            document.getElementById('collateralLabel').innerText = collateralPercent + '%';

            // Base rate scales
            let baseRate = 0.0125; // 1.25%
            if (risk === 'Low') baseRate -= 0.0025;
            if (risk === 'High') baseRate += 0.0050;

            if (collateralPercent >= 80) baseRate -= 0.0020;
            else if (collateralPercent >= 50) baseRate -= 0.0010;

            baseRate = Math.max(0.0085, Math.min(0.0175, baseRate));

            // Pro-rata tenor calculation
            const structuringFee = faceValue * baseRate * (tenorMonths / 12);
            const transmissionFee = 850;
            const legalFee = faceValue > 10000000 ? 5000 : 2500;

            const totalFee = structuringFee + transmissionFee + legalFee;
            const requiredCollateral = faceValue * (collateralPercent / 100);
            const effectiveRate = (totalFee / faceValue) * 100 * (12 / tenorMonths);

            // Update DOM
            document.getElementById('structuringFeeText').innerText = '$' + Math.round(structuringFee).toLocaleString();
            document.getElementById('legalFeeText').innerText = '$' + legalFee.toLocaleString();
            document.getElementById('totalFeeText').innerText = '$' + Math.round(totalFee).toLocaleString();
            document.getElementById('effectiveRateText').innerText = effectiveRate.toFixed(3) + '%';
            document.getElementById('requiredCollateralText').innerText = '$' + Math.round(requiredCollateral).toLocaleString();
        }

        // Attach listeners for calculator
        document.getElementById('faceValue').addEventListener('input', calculateFees);
        document.getElementById('collateralPercent').addEventListener('input', calculateFees);
        document.getElementById('tenor').addEventListener('change', calculateFees);
        document.querySelectorAll('input[name="risk"]').forEach(el => el.addEventListener('change', calculateFees));
        
        // Run initial calculation
        calculateFees();
    </script>
</body>
</html>
