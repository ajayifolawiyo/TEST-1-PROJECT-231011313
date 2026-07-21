<?php
/**
 * Global Bridge SBLC Advisory - AI Chat API (PHP Version)
 * Communicates directly with Gemini API using secure cURL.
 */

header('Content-Type: application/json');

// Get POST body
$input = json_decode(file_get_contents('php://input'), true);
$message = isset($input['message']) ? trim($input['message']) : '';

if (empty($message)) {
    echo json_encode(['error' => 'Message parameter is required.']);
    exit;
}

// Retrieve Gemini API Key from environment or fallback
$api_key = getenv('GEMINI_API_KEY');
if (!$api_key) {
    // If not found in env, check if there's a custom config or .env parsed
    $api_key = "YOUR_GEMINI_API_KEY_HERE"; // User can replace this in hosting environment
}

if ($api_key === "YOUR_GEMINI_API_KEY_HERE" || empty($api_key)) {
    // Return a smart trade advisor response if API key is not configured yet
    $fallback_responses = [
        "rules" => "Under ICC URDG 758, a Standby Letter of Credit must state clearly that it is subject to these rules. The liability of the issuing bank is separate from the underlying commercial transaction (Article 5). Would you like to check a specific clause?",
        "pricing" => "Our structuring fee is 0.85% to 1.50% depending on the underwritten collateral percentage. The SWIFT MT760 transmission tariff is fixed at a flat €850.",
        "swift" => "A SWIFT MT760 contains tags like :20: (Transaction Reference Number), :30: (Date of Effect), :40C: (Applicable Rules), and :77C: (Details of Guarantee). Our Draft Builder tool can generate this spec for you automatically.",
        "default" => "Global Bridge Advisory specializes in designing compliant SBLC structures. Please consult our Fee & Collateral Estimator or the MT760 SWIFT builder to configure your parameters precisely. For active file audits, email compliance@globalbridgesblc.com."
    ];

    $matched_fallback = $fallback_responses['default'];
    $lower_msg = strtolower($message);
    if (strpos($lower_msg, 'rule') !== false || strpos($lower_msg, 'urdg') !== false || strpos($lower_msg, 'ucp') !== false) {
        $matched_fallback = $fallback_responses['rules'];
    } elseif (strpos($lower_msg, 'fee') !== false || strpos($lower_msg, 'cost') !== false || strpos($lower_msg, 'price') !== false) {
        $matched_fallback = $fallback_responses['pricing'];
    } elseif (strpos($lower_msg, 'swift') !== false || strpos($lower_msg, 'mt760') !== false) {
        $matched_fallback = $fallback_responses['swift'];
    }

    echo json_encode(['text' => $matched_fallback . "\n\n*(Note: To enable direct live Gemini AI responses in your PHP hosting, configure the GEMINI_API_KEY variable in your server environment.)*"]);
    exit;
}

// Prepare Gemini API Endpoint (v1beta model: gemini-3.5-flash)
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent?key=" . $api_key;

$system_instruction = "You are the lead Trade Finance Advisor at Global Bridge SBLC Advisory (GBA). Your expertise is in Standby Letters of Credit (SBLC - SWIFT MT760), Bank Guarantees (BG), and structured trade credit instruments under ICC rules (UCP 600, URDG 758, ISP98). Answer user questions with high fidelity, precision, and financial correctness. Be transparent about fees, regulatory compliance, eligibility criteria, and procedures. GBA is an advisory firm, SBLCs are structured by GBA and issued via major SWIFT-capable financial institutions. Keep responses concise, professional, clear, and structured.";

$payload = [
    "contents" => [
        [
            "parts" => [
                ["text" => $message]
            ]
        ]
    ],
    "systemInstruction" => [
        "parts" => [
            ["text" => $system_instruction]
        ]
    ],
    "generationConfig" => [
        "temperature" => 0.7,
        "maxOutputTokens" => 1024
    ]
];

// Execute cURL request to Gemini API
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code !== 200) {
    echo json_encode([
        'error' => 'API request failed with code ' . $http_code,
        'text' => 'We are experiencing elevated SWIFT network latency. Please query our trade desk directly at compliance@globalbridgesblc.com for urgent file reviews.'
    ]);
    exit;
}

$response_data = json_decode($response, true);
$ai_text = isset($response_data['candidates'][0]['content']['parts'][0]['text']) 
    ? $response_data['candidates'][0]['content']['parts'][0]['text'] 
    : 'No response could be compiled. Please refine your query parameters.';

echo json_encode(['text' => $ai_text]);
