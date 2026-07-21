<?php
/**
 * Global Bridge SBLC Advisory - Core Portal
 * Governed by ICC URDG 758 / UCP 600 / ISP98 standards.
 */
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Bridge SBLC Portal - Structured Trade Finance</title>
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
                <a href="index.php" class="text-amber-400 font-semibold transition-colors flex items-center space-x-1 shrink-0">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span>Home</span>
                </a>
                <a href="about.php" class="hover:text-amber-400 text-gray-300 transition-colors shrink-0">About Us</a>
                
                <!-- Tools Dropdown -->
                <div class="relative group py-1.5 shrink-0">
                    <button onclick="toggleToolsDropdown(event)" class="flex items-center space-x-1 hover:text-amber-400 text-gray-300 transition-colors focus:outline-none py-1.5">
                        <span>Tools</span>
                        <svg class="w-3.5 h-3.5 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <!-- Dropdown list -->
                    <div id="toolsDropdown" class="absolute left-0 top-full mt-1 w-64 bg-[#1E293B] border border-gray-700 rounded-lg shadow-xl py-2 hidden group-hover:block hover:block z-50">
                        <a href="index.php" onclick="closeToolsDropdown()" class="block px-4 py-2 hover:bg-gray-800 hover:text-amber-400 text-amber-400 font-semibold transition-colors">SBLC Intelligence</a>
                        <a href="estimator.php" onclick="closeToolsDropdown()" class="block px-4 py-2 hover:bg-gray-800 hover:text-amber-400 text-gray-300 transition-colors">Cost & Collateral Estimator</a>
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

        <!-- SECTION 1: CORPORATE INTELLIGENCE & TRUST METRICS -->
        <section id="overview" class="space-y-8">
            <div class="bg-gradient-to-r from-[#1E293B] to-[#0F172A] rounded-2xl p-8 md:p-12 text-white relative overflow-hidden">
                <div class="max-w-3xl space-y-4">
                    <span class="bg-amber-500/20 text-amber-300 border border-amber-500/30 px-3.5 py-1 rounded-full text-xs font-semibold tracking-wider uppercase font-mono">
                        Global Trade Finance Solutions
                    </span>
                    <h2 class="font-display font-bold text-3xl md:text-5xl tracking-tight leading-tight">
                        Structuring Irrevocable Standby Letters of Credit (SBLC) with Absolute Security.
                    </h2>
                    <p class="text-gray-300 text-sm md:text-base leading-relaxed">
                        Global Bridge specializes in corporate credit structuring under ICC standard practices. We coordinate directly with major clearing bank networks to issue valid MT760 instruments, ensuring acceptability, regulatory adherence, and liquidity retention.
                    </p>
                    <div class="pt-4 flex flex-wrap gap-4">
                        <a href="estimator.php" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold text-xs py-3 px-6 rounded transition-colors">
                            Calculate Collateral Fees
                        </a>
                        <a href="contact.php" class="bg-white/10 hover:bg-white/20 text-white font-semibold text-xs py-3 px-6 rounded border border-white/20 transition-colors">
                            Request Advisory Consultation
                        </a>
                    </div>
                </div>
            </div>

            <!-- Trust pillars grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-xl border border-gray-200">
                    <div class="text-amber-600 mb-3 font-mono font-bold">01 / REGISTRATION</div>
                    <h3 class="font-display font-bold text-base text-[#1E293B] mb-2">Government & FCA Verified</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Registered under Companies House UK (Company Number #12498214) with formal compliance listing. Public audits are accessible under active verification parameters.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-xl border border-gray-200">
                    <div class="text-amber-600 mb-3 font-mono font-bold">02 / LICENSING</div>
                    <h3 class="font-display font-bold text-base text-[#1E293B] mb-2">Structured Under ICC Rules</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Every financial transaction, draft, and underwriting file is formulated strictly under ICC URDG 758, ISP98, and standard documentary credit rules.
                    </p>
                </div>
                <div class="bg-white p-6 rounded-xl border border-gray-200">
                    <div class="text-amber-600 mb-3 font-mono font-bold">03 / TEAM INTEGRITY</div>
                    <h3 class="font-display font-bold text-base text-[#1E293B] mb-2">Professional Credentials</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Our managing officers are certified experts (CITF, CDCS, LL.M.) with deep, verifiable experience in global trade compliance and SWIFT protocols.
                    </p>
                </div>
            </div>
        </section>

        <!-- Dynamic Tools Index Section -->
        <section class="bg-white rounded-xl border border-gray-200 p-6 md:p-8 space-y-6">
            <div class="border-b pb-4">
                <h3 class="font-display font-bold text-xl text-[#1E293B]">Advisory Tools & Interactive Services</h3>
                <p class="text-xs text-gray-500">Access our secure structural instruments and testing consoles below.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Tool 1 -->
                <div class="border rounded-xl p-5 hover:border-amber-500 transition-colors flex flex-col justify-between space-y-3">
                    <div>
                        <div class="bg-amber-50 text-amber-800 p-2 rounded-lg inline-block mb-2">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <h4 class="font-display font-bold text-sm text-[#1E293B]">Cost & Collateral Estimator</h4>
                        <p class="text-xs text-gray-500 mt-1">Estimate pro-rata pricing structures, bank transmission rates, and collateral reserves.</p>
                    </div>
                    <a href="estimator.php" class="text-amber-600 font-semibold text-xs hover:underline flex items-center">
                        <span>Launch Estimator</span>
                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>

                <!-- Tool 2 -->
                <div class="border rounded-xl p-5 hover:border-amber-500 transition-colors flex flex-col justify-between space-y-3">
                    <div>
                        <div class="bg-amber-50 text-amber-800 p-2 rounded-lg inline-block mb-2">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M4 8h16M4 16h16"></path></svg>
                        </div>
                        <h4 class="font-display font-bold text-sm text-[#1E293B]">SWIFT MT760 Draft Builder</h4>
                        <p class="text-xs text-gray-500 mt-1">Generate ICC URDG 758 tested standby guarantees and corporate operative drafts.</p>
                    </div>
                    <a href="draft_builder.php" class="text-amber-600 font-semibold text-xs hover:underline flex items-center">
                        <span>Launch Draft Builder</span>
                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>

                <!-- Tool 3 -->
                <div class="border rounded-xl p-5 hover:border-amber-500 transition-colors flex flex-col justify-between space-y-3">
                    <div>
                        <div class="bg-amber-50 text-amber-800 p-2 rounded-lg inline-block mb-2">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                        </div>
                        <h4 class="font-display font-bold text-sm text-[#1E293B]">AI Trade Compliance Desk</h4>
                        <p class="text-xs text-gray-500 mt-1">Audit trade agreements, clarify performance guarantees, and review legal directives.</p>
                    </div>
                    <a href="advisor.php" class="text-amber-600 font-semibold text-xs hover:underline flex items-center">
                        <span>Launch Advisory Desk</span>
                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>

                <!-- Tool 4 -->
                <div class="border rounded-xl p-5 hover:border-amber-500 transition-colors flex flex-col justify-between space-y-3">
                    <div>
                        <div class="bg-amber-50 text-amber-800 p-2 rounded-lg inline-block mb-2">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <h4 class="font-display font-bold text-sm text-[#1E293B]">Trust & Compliance Hub</h4>
                        <p class="text-xs text-gray-500 mt-1">Verify active bank reference records, issuance banks, and proof hashes.</p>
                    </div>
                    <a href="registry.php" class="text-amber-600 font-semibold text-xs hover:underline flex items-center">
                        <span>Launch Trust Hub</span>
                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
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
    </script>
</body>
</html>
