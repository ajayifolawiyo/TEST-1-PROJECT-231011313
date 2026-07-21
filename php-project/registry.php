<?php
$verified_ledger = [
    [
        'id' => 'GBA-SBLC-763291',
        'type' => 'Standby Letter of Credit (MT760)',
        'amount' => '$5,000,000 USD',
        'rules' => 'ICC URDG 758',
        'status' => 'Operative / Active',
        'timestamp' => '2026-07-20 14:32 UTC',
        'issuer' => 'Barclays Bank Plc, London',
        'hash' => '8a9f23e4d580b0c1e2f3a4b5c6d7e8f9a0b1c2d3'
    ],
    [
        'id' => 'GBA-BG-109283',
        'type' => 'Bank Guarantee (MT760)',
        'amount' => '€12,500,000 EUR',
        'rules' => 'ICC URDG 758',
        'status' => 'Operative / Active',
        'timestamp' => '2026-07-18 09:15 UTC',
        'issuer' => 'Deutsche Bank AG, Frankfurt',
        'hash' => 'f1e2d3c4b5a69788a7b6c5d4e3f2a1b0c9d8e7f6'
    ],
    [
        'id' => 'GBA-SBLC-992144',
        'type' => 'Standby Letter of Credit (MT760)',
        'amount' => '$8,250,000 USD',
        'rules' => 'ICC ISP98',
        'status' => 'Awaiting Underwriter Pledge',
        'timestamp' => '2026-07-21 08:11 UTC',
        'issuer' => 'HSBC Bank Plc, London',
        'hash' => 'c3d4e5f6a7b8c9d0e1f2a3b4c5d6e7f8a9b0c1d2'
    ]
];
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trust & Compliance Hub - Global Bridge SBLC Advisory</title>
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
                        <a href="estimator.php" onclick="closeToolsDropdown()" class="block px-4 py-2 hover:bg-gray-800 hover:text-amber-400 text-gray-300 transition-colors">Cost & Collateral Estimator</a>
                        <a href="draft_builder.php" onclick="closeToolsDropdown()" class="block px-4 py-2 hover:bg-gray-800 hover:text-amber-400 text-gray-300 transition-colors">SWIFT MT760 Draft Builder</a>
                        <a href="advisor.php" onclick="closeToolsDropdown()" class="block px-4 py-2 hover:bg-gray-800 hover:text-amber-400 text-gray-300 transition-colors">AI Trade Compliance Desk</a>
                        <a href="registry.php" onclick="closeToolsDropdown()" class="block px-4 py-2 hover:bg-gray-800 hover:text-amber-400 text-amber-400 font-semibold transition-colors">Trust & Compliance Hub</a>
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

        <!-- SECTION 5: FIDUCIARY REGISTRY LEDGER -->
        <section class="bg-white rounded-xl border border-gray-200 p-6 md:p-8 space-y-6">
            <div class="border-b pb-4 flex flex-col md:flex-row justify-between items-start md:items-center space-y-4 md:space-y-0">
                <div>
                    <h3 class="font-display font-bold text-xl text-[#1E293B]">Fiduciary Underwriting Ledger</h3>
                    <p class="text-xs text-gray-500">Public registry of active Standby Letters of Credit (SBLC) underwritten or advised by Global Bridge.</p>
                </div>
                <div class="flex items-center space-x-2">
                    <input type="text" id="ledgerSearchInput" onkeyup="filterLedger()" placeholder="Search Reference / Issuer..." class="text-xs p-2 border border-gray-300 rounded focus:border-amber-500 outline-none w-64">
                </div>
            </div>

            <!-- Ledger Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse" id="ledgerTable">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-400 font-semibold tracking-wider">
                            <th class="p-3.5">Reference ID</th>
                            <th class="p-3.5">Instrument Type</th>
                            <th class="p-3.5">Face Value</th>
                            <th class="p-3.5">Issuer Bank</th>
                            <th class="p-3.5">Rules</th>
                            <th class="p-3.5">Status</th>
                            <th class="p-3.5">Underwriter Proof Hash</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        <?php foreach($verified_ledger as $row): ?>
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="p-3.5 font-mono text-[#1E293B] font-semibold"><?php echo $row['id']; ?></td>
                            <td class="p-3.5 text-gray-600"><?php echo $row['type']; ?></td>
                            <td class="p-3.5 font-mono text-[#1E293B] font-bold"><?php echo $row['amount']; ?></td>
                            <td class="p-3.5 text-gray-500 text-[11px]"><?php echo $row['issuer']; ?></td>
                            <td class="p-3.5 text-gray-500 font-mono"><?php echo $row['rules']; ?></td>
                            <td class="p-3.5">
                                <?php if($row['status'] === 'Operative / Active'): ?>
                                <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-1 rounded-full text-[10px] font-bold inline-flex items-center">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1"></span>
                                    ACTIVE
                                </span>
                                <?php else: ?>
                                <span class="bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-1 rounded-full text-[10px] font-bold inline-flex items-center">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1"></span>
                                    PENDING
                                </span>
                                <?php endif; ?>
                            </td>
                            <td class="p-3.5 font-mono text-gray-400 text-[10px] select-all"><?php echo $row['hash']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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

        // Filter table ledger entries
        function filterLedger() {
            const input = document.getElementById('ledgerSearchInput');
            const filter = input.value.toUpperCase();
            const table = document.getElementById('ledgerTable');
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                let tdRef = tr[i].getElementsByTagName('td')[0];
                let tdIssuer = tr[i].getElementsByTagName('td')[3];
                if (tdRef || tdIssuer) {
                    let textRef = tdRef.textContent || tdRef.innerText;
                    let textIssuer = tdIssuer.textContent || tdIssuer.innerText;
                    if (textRef.toUpperCase().indexOf(filter) > -1 || textIssuer.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        }
    </script>
</body>
</html>
