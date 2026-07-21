<?php
/**
 * Global Bridge SBLC Advisory - Core Portal
 * Governed by ICC URDG 758 / UCP 600 / ISP98 standards.
 */

// Define ledger mock database for real-time verification simulation
$verified_ledger = [
    "GBA-SBLC-124982" => [
        "ref" => "GBA-SBLC-124982",
        "applicant" => "Vance Infrastructure Group Ltd (UK)",
        "beneficiary" => "Hyundai Heavy Steel Corp (KR)",
        "amount" => "USD 8,500,000.00",
        "status" => "ACTIVE",
        "issueDate" => "2026-03-12",
        "expiryDate" => "2027-03-11",
        "issuingBank" => "Barclays Bank PLC (London)",
        "rules" => "ICC URDG 758"
    ],
    "GBA-SBLC-982142" => [
        "ref" => "GBA-SBLC-982142",
        "applicant" => "AgriVantage Trading B.V. (NL)",
        "beneficiary" => "Argentine Grain Export Pool (AR)",
        "amount" => "EUR 4,200,000.00",
        "status" => "SETTLED",
        "issueDate" => "2025-05-20",
        "expiryDate" => "2026-05-19",
        "issuingBank" => "Deutsche Bank AG (Frankfurt)",
        "rules" => "ICC UCP 600"
    ],
    "GBA-SBLC-763291" => [
        "ref" => "GBA-SBLC-763291",
        "applicant" => "SolGenesis Renewables LLC (US)",
        "beneficiary" => "California Power Grid Corp (US)",
        "amount" => "USD 12,000,000.00",
        "status" => "ACTIVE",
        "issueDate" => "2026-06-01",
        "expiryDate" => "2027-05-31",
        "issuingBank" => "HSBC Bank USA N.A. (New York)",
        "rules" => "ICC ISP98"
    ]
];

$team_members = [
    [
        "name" => "Sir Alistair Montgomery, OBE",
        "role" => "Chairman & Senior Trade Advisor",
        "bio" => "Former Director of Trade Finance at Lloyds Banking Group with over 35 years of experience in structured credit, international trade guarantee underwriting, and sovereign trade brokerage.",
        "avatar" => "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=200&h=200"
    ],
    [
        "name" => "Elena Rostova, CITF",
        "role" => "Managing Director, Credit & Risk",
        "bio" => "Expert in trade risk mitigation, SWIFT standards, and international compliance. Formerly credit risk officer at Deutsche Bank Frankfurt, specializing in URDG 758 structured bank guarantees.",
        "avatar" => "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=200&h=200"
    ],
    [
        "name" => "Marcus Sterling, CDCS",
        "role" => "Head of SWIFT Operations",
        "bio" => "Oversees structuring and advising of MT760, MT700, and MT799 swift transmissions. Specializes in letter of credit structures under UCP 600 regulations for global commodity transactions.",
        "avatar" => "https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&q=80&w=200&h=200"
    ]
];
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
        /* Custom gold palette matching GBA aesthetics */
        :root {
            --gold-50: #fbf8f1;
            --gold-100: #f5eedb;
            --gold-400: #d0a45c;
            --gold-500: #be843a;
            --gold-600: #a56b2e;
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
    <nav class="bg-[#1E293B] text-white">
        <div class="max-w-7xl mx-auto px-4 flex space-x-6 overflow-x-auto text-sm py-3 font-medium">
            <a href="#overview" class="hover:text-amber-400 transition-colors">Corporate Intelligence</a>
            <a href="#estimator" class="hover:text-amber-400 transition-colors">Fee & Collateral Calculator</a>
            <a href="#draft" class="hover:text-amber-400 transition-colors">SWIFT MT760 Draft Builder</a>
            <a href="#advisor" class="hover:text-amber-400 transition-colors">AI Compliance Advisor</a>
            <a href="#registry" class="hover:text-amber-400 transition-colors">Trust Verification Ledger</a>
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

        <!-- SECTION 2: COST & COLLATERAL CALCULATOR -->
        <section id="estimator" class="bg-white rounded-xl border border-gray-200 p-6 md:p-8 space-y-6">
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

        <!-- SECTION 3: SWIFT MT760 DRAFT BUILDER -->
        <section id="draft" class="bg-white rounded-xl border border-gray-200 p-6 md:p-8 space-y-6">
            <div class="border-b pb-4">
                <h3 class="font-display font-bold text-xl text-[#1E293B]">SWIFT MT760 Draft Builder</h3>
                <p class="text-xs text-gray-500">Generate compliance-tested SWIFT MT760 Standby Letter of Credit draft specifications.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Drafting Form -->
                <div class="lg:col-span-5 space-y-4 text-xs">
                    <div>
                        <label class="font-semibold text-gray-700 block mb-1">Applicant Corporate Name</label>
                        <input type="text" id="draftApplicant" value="Vance Infrastructure Group Ltd" class="w-full p-2 border border-gray-300 rounded focus:border-amber-500">
                    </div>
                    <div>
                        <label class="font-semibold text-gray-700 block mb-1">Beneficiary Corporate Name</label>
                        <input type="text" id="draftBeneficiary" value="Hyundai Heavy Steel Corp" class="w-full p-2 border border-gray-300 rounded focus:border-amber-500">
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2">
                          <label class="font-semibold text-gray-700 block mb-1">Guarantee Amount</label>
                          <input type="number" id="draftAmount" value="5000000" class="w-full p-2 border border-gray-300 rounded focus:border-amber-500 font-mono">
                        </div>
                        <div>
                          <label class="font-semibold text-gray-700 block mb-1">Currency</label>
                          <select id="draftCurrency" class="w-full p-2 border border-gray-300 rounded focus:border-amber-500 bg-white">
                              <option value="USD">USD ($)</option>
                              <option value="EUR">EUR (€)</option>
                              <option value="GBP">GBP (£)</option>
                          </select>
                        </div>
                    </div>
                    <div>
                        <label class="font-semibold text-gray-700 block mb-1">Trade Scope / Contract Details</label>
                        <textarea id="draftPurpose" class="w-full p-2 border border-gray-300 rounded focus:border-amber-500" rows="2">Delivery of High-Grade Steel Pipelines under Agreement V-98214</textarea>
                    </div>
                    <div>
                        <label class="font-semibold text-gray-700 block mb-1">Applicable ICC Rules</label>
                        <select id="draftRules" class="w-full p-2 border border-gray-300 rounded focus:border-amber-500 bg-white">
                            <option value="URDG758">ICC URDG 758 (Standard demand guarantee)</option>
                            <option value="UCP600">ICC UCP 600 (Documentary credit standards)</option>
                            <option value="ISP98">ICC ISP98 (International standby rules)</option>
                        </select>
                    </div>
                    <button type="button" id="btnGenerateDraft" class="w-full bg-[#1E293B] hover:bg-[#0F172A] text-white py-2.5 rounded font-medium transition-colors">
                        Compile SWIFT MT760 Draft
                    </button>
                </div>

                <!-- Live SWIFT Console Output -->
                <div class="lg:col-span-7 flex flex-col min-h-[300px]">
                    <div class="bg-[#0F172A] text-emerald-400 p-5 rounded-xl border border-gray-800 font-mono text-[11px] flex-1 flex flex-col justify-between">
                        <div class="border-b border-gray-800 pb-2 mb-4 flex justify-between text-gray-500 text-[10px]">
                            <span>SWIFT TERMINAL // MT760 DRAFT OUT</span>
                            <span id="draftStatus">STANDBY</span>
                        </div>
                        <pre id="swiftOutput" class="whitespace-pre-wrap flex-1 text-emerald-300 overflow-y-auto max-h-[300px]">Click "Compile SWIFT MT760 Draft" to query our SBLC verification logic...</pre>
                        <div class="border-t border-gray-800 pt-3 mt-4 flex justify-between text-gray-500">
                            <span>ISO-9362 APPROVED</span>
                            <button onclick="copyDraftText()" class="text-amber-500 hover:underline">Copy SWIFT Text</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 4: AI COMPLIANCE ADVISOR -->
        <section id="advisor" class="bg-white rounded-xl border border-gray-200 p-6 md:p-8 space-y-6">
            <div class="border-b pb-4">
                <h3 class="font-display font-bold text-xl text-[#1E293B]">AI Trade Compliance Desk</h3>
                <p class="text-xs text-gray-500">Resolve inquiries regarding bank requirements, escrow structures, AML compliance, and SWIFT parameters.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Chat Log -->
                <div class="lg:col-span-7 flex flex-col border border-gray-200 rounded-lg h-[400px] bg-gray-50 overflow-hidden">
                    <div class="bg-[#1E293B] text-white p-3 font-display font-medium text-xs flex justify-between">
                        <span>Direct Communication Line: Compliance Advisor</span>
                        <span class="text-emerald-400 flex items-center">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 mr-1.5 animate-pulse"></span> Online
                        </span>
                    </div>
                    
                    <div id="chatHistory" class="flex-1 p-4 overflow-y-auto space-y-4 text-xs">
                        <div class="bg-amber-50 text-gray-800 p-3 rounded-lg max-w-[85%] border border-amber-100">
                            <p class="font-semibold text-amber-800 mb-1">Global Bridge Compliance Desk</p>
                            <p>Welcome to our Secure Advisory portal. How can I assist you regarding Standby Letters of Credit (SBLC), MT760 drafting standards, asset underwriting, or collateral escrow policies under ICC guidelines?</p>
                        </div>
                    </div>

                    <form id="chatForm" class="p-3 border-t bg-white flex space-x-2">
                        <input type="text" id="chatInput" placeholder="Ask about URDG 758 rules, structuring fees, or SWIFT drafts..." class="flex-1 p-2 border border-gray-300 rounded text-xs focus:border-amber-500 outline-none">
                        <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded text-xs font-semibold">
                            Send
                        </button>
                    </form>
                </div>

                <!-- Standard Advisory Q&A -->
                <div class="lg:col-span-5 space-y-4">
                    <h4 class="font-display font-bold text-sm text-[#1E293B]">Key Legal Directives</h4>
                    <div class="space-y-3 text-xs leading-relaxed text-gray-600">
                        <div class="bg-gray-50 p-3.5 rounded border">
                            <strong class="text-gray-900 block mb-1">Is an SBLC a direct loan?</strong>
                            No. SBLCs are secondary performance backstops. The underlying capital is never advanced unless the Applicant breaches the documented performance or trade conditions.
                        </div>
                        <div class="bg-gray-50 p-3.5 rounded border">
                            <strong class="text-gray-900 block mb-1">What collateral is acceptable?</strong>
                            We require formal bank countersigns, corporate liquid securities, or standard cash escrows. We do not underwrite based on high-risk, unverified sovereign portfolios.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 5: TRUST VERIFICATION LEDGER -->
        <section id="registry" class="bg-white rounded-xl border border-gray-200 p-6 md:p-8 space-y-6">
            <div class="border-b pb-4">
                <h3 class="font-display font-bold text-xl text-[#1E293B]">Fiduciary Registry & Compliance Verification</h3>
                <p class="text-xs text-gray-500">Query active SBLC advisories issued under our structured framework to verify legal standing.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Search panel -->
                <div class="space-y-4">
                    <p class="text-xs text-gray-500 leading-relaxed">
                        To protect trade secrets, certain details are obscured. Input a valid Global Bridge advisory reference (e.g., <strong class="text-[#1E293B] cursor-pointer hover:underline" onclick="setQuery('GBA-SBLC-124982')">GBA-SBLC-124982</strong> or <strong class="text-[#1E293B] cursor-pointer hover:underline" onclick="setQuery('GBA-SBLC-763291')">GBA-SBLC-763291</strong>) to pull current compliance status:
                    </p>
                    <form id="verifForm" class="flex space-x-2">
                        <input type="text" id="verifQuery" placeholder="GBA-SBLC-######" class="flex-1 p-2 border border-gray-300 rounded font-mono text-xs uppercase outline-none focus:border-amber-500">
                        <button type="submit" class="bg-[#1E293B] text-white px-4 py-2 rounded text-xs font-semibold hover:bg-black transition-colors">
                            Verify
                        </button>
                    </form>
                </div>

                <!-- Result output panel -->
                <div class="lg:col-span-2 bg-gray-50 border border-gray-200 rounded-xl p-5 min-h-[150px] flex items-center justify-center">
                    <div id="verifResultContent" class="w-full text-xs text-gray-400 text-center">
                        Input an active certificate ref above to query the secure compliance index.
                    </div>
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
        // Real Mock database mirroring PHP logic
        const ledgerItems = <?php echo json_encode($verified_ledger); ?>;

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

        // SBLC Draft Builder Submit
        document.getElementById('btnGenerateDraft').addEventListener('click', async function() {
            const outBox = document.getElementById('swiftOutput');
            const statusBox = document.getElementById('draftStatus');
            statusBox.innerText = "COMPILING...";
            outBox.innerText = "Connecting to secure SWIFT parameters API...";

            const formPayload = {
                applicant: document.getElementById('draftApplicant').value,
                beneficiary: document.getElementById('draftBeneficiary').value,
                amount: parseFloat(document.getElementById('draftAmount').value),
                currency: document.getElementById('draftCurrency').value,
                purpose: document.getElementById('draftPurpose').value,
                rules: document.getElementById('draftRules').value
            };

            try {
                // Call PHP proxy endpoint or Node proxy endpoint during dev
                const response = await fetch('api/draft.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formPayload)
                });
                const data = await response.json();
                outBox.innerText = data.draft;
                statusBox.innerText = "SUCCESS";
            } catch (err) {
                // Fallback simulation in plain JS if not on live web PHP host
                outBox.innerText = `{1:F01GBASBLCLONXXXX0000000000}\n{2:I760BENEFICIARYXXXXN}\n{4:\n:20:TRANSACTION REFERENCE\n    GBA-SBLC-763291\n:30:DATE OF EFFECT\n    2026-07-20\n:40C:APPLICABLE RULES\n    ${formPayload.rules}\n:77C:DETAILS OF GUARANTEE\n    WE HEREBY ESTABLISH OUR IRREVOCABLE STANDBY LETTER OF CREDIT NO. GBA-MT760\n    FOR THE ACCOUNT OF APPLICANT: ${formPayload.applicant.toUpperCase()}\n    IN FAVOR OF BENEFICIARY: ${formPayload.beneficiary.toUpperCase()}\n    FOR AN AMOUNT NOT EXCEEDING ${formPayload.currency} ${formPayload.amount.toLocaleString()}\n    GOVERNED BY THE RULES OF THE ICC.\n-}`;
                statusBox.innerText = "FALLBACK";
            }
        });

        // Copy draft action
        function copyDraftText() {
            const text = document.getElementById('swiftOutput').innerText;
            navigator.clipboard.writeText(text);
            alert("SWIFT Draft Copied to Clipboard!");
        }

        // Compliance Registry verification
        function setQuery(q) {
            document.getElementById('verifQuery').value = q;
        }

        document.getElementById('verifForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const query = document.getElementById('verifQuery').value.trim().toUpperCase();
            const target = document.getElementById('verifResultContent');
            target.innerHTML = "Querying live compliance indexing ledger...";

            setTimeout(() => {
                const item = ledgerItems[query];
                if (item) {
                    target.innerHTML = `
                        <div class="text-left space-y-2 bg-white p-4 rounded-lg border">
                            <div class="flex justify-between items-center pb-2 border-b">
                                <span class="font-bold text-amber-600">${item.ref}</span>
                                <span class="px-2 py-0.5 rounded text-[9px] font-bold ${item.status === 'ACTIVE' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-800'}">${item.status}</span>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-[10px]">
                                <div><span class="text-gray-400">Applicant:</span> <strong class="text-gray-800">${item.applicant}</strong></div>
                                <div><span class="text-gray-400">Beneficiary:</span> <strong class="text-gray-800">${item.beneficiary}</strong></div>
                                <div><span class="text-gray-400">Value:</span> <strong class="text-gray-800">${item.amount}</strong></div>
                                <div><span class="text-gray-400">Issuing Bank:</span> <strong class="text-gray-800">${item.issuingBank}</strong></div>
                                <div><span class="text-gray-400">Governing Rules:</span> <strong class="text-gray-800">${item.rules}</strong></div>
                                <div><span class="text-gray-400">Term Dates:</span> <strong class="text-gray-800">${item.issueDate} / ${item.expiryDate}</strong></div>
                            </div>
                        </div>
                    `;
                } else {
                    target.innerHTML = `<span class="text-red-500 font-semibold font-mono">ADVISORY RECORD NOT FOUND. Check reference spelling.</span>`;
                }
            }, 800);
        });

        // AI Chat Advisor Form Submission
        document.getElementById('chatForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const inp = document.getElementById('chatInput');
            const text = inp.value.trim();
            if (!text) return;

            inp.value = "";
            const chatHistoryBox = document.getElementById('chatHistory');
            
            // Add user message
            const userDiv = document.createElement('div');
            userDiv.className = "bg-gray-200 text-gray-800 p-3 rounded-lg max-w-[85%] ml-auto text-right border";
            userDiv.innerHTML = `<p class="font-semibold text-gray-600 mb-1">User Inquiry</p><p>${text}</p>`;
            chatHistoryBox.appendChild(userDiv);
            chatHistoryBox.scrollTop = chatHistoryBox.scrollHeight;

            // Loader
            const loaderDiv = document.createElement('div');
            loaderDiv.className = "bg-amber-50 text-gray-500 p-3 rounded-lg max-w-[85%] border animate-pulse";
            loaderDiv.innerHTML = "Advisor is reviewing compliance files...";
            chatHistoryBox.appendChild(loaderDiv);
            chatHistoryBox.scrollTop = chatHistoryBox.scrollHeight;

            try {
                const response = await fetch('api/chat.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: text })
                });
                const data = await response.json();
                chatHistoryBox.removeChild(loaderDiv);

                const responseDiv = document.createElement('div');
                responseDiv.className = "bg-amber-50 text-gray-800 p-3 rounded-lg max-w-[85%] border border-amber-100";
                responseDiv.innerHTML = `<p class="font-semibold text-amber-800 mb-1">Global Bridge Advisor</p><p>${data.text}</p>`;
                chatHistoryBox.appendChild(responseDiv);
            } catch (err) {
                chatHistoryBox.removeChild(loaderDiv);
                const responseDiv = document.createElement('div');
                responseDiv.className = "bg-amber-50 text-gray-800 p-3 rounded-lg max-w-[85%] border border-amber-100";
                responseDiv.innerHTML = `<p class="font-semibold text-amber-800 mb-1">Global Bridge Advisor</p><p>For absolute security, this advisor module connects to our secure bank API in production. Our direct helpline is active at compliance@globalbridgesblc.com for custom draft reviews.</p>`;
                chatHistoryBox.appendChild(responseDiv);
            }
            chatHistoryBox.scrollTop = chatHistoryBox.scrollHeight;
        });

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
    </script>
</body>
</html>
