<?php
/**
 * Global Bridge SBLC Advisory - SWIFT MT760 Draft Generator (PHP Version)
 */

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

$applicant   = isset($input['applicant']) ? htmlspecialchars(trim($input['applicant'])) : 'Vance Infrastructure Group Ltd';
$beneficiary = isset($input['beneficiary']) ? htmlspecialchars(trim($input['beneficiary'])) : 'Hyundai Heavy Steel Corp';
$amount      = isset($input['amount']) ? floatval($input['amount']) : 5000000;
$currency    = isset($input['currency']) ? htmlspecialchars(trim($input['currency'])) : 'USD';
$purpose     = isset($input['purpose']) ? htmlspecialchars(trim($input['purpose'])) : 'General Trade Contract';
$rules       = isset($input['rules']) ? htmlspecialchars(trim($input['rules'])) : 'URDG758';

$ref_num = "GBA-SBLC-" . rand(100000, 999999);
$date_effect = date("Y-m-d");
$expiry_date = date("Y-m-d", strtotime("+1 year"));

$api_key = getenv('GEMINI_API_KEY');
if (!$api_key || $api_key === "YOUR_GEMINI_API_KEY_HERE") {
    // Elegant standard fallback drafting template conforming to real-world SWIFT standards
    $swift_draft = "{1:F01GBASBLCLONXXXX0000000000}
{2:I760" . strtoupper(substr(str_replace(' ', '', $beneficiary), 0, 8)) . "XXXXN}
{3:{108:" . rand(10000000, 99999999) . "}}
{4:
:20:TRANSACTION REFERENCE NUMBER
    " . $ref_num . "
:30:DATE OF EFFECT
    " . $date_effect . "
:40C:APPLICABLE RULES
    " . $rules . "
:77C:DETAILS OF GUARANTEE
    WE HEREBY ESTABLISH OUR IRREVOCABLE STANDBY LETTER OF CREDIT NO. " . $ref_num . "
    FOR THE ACCOUNT OF APPLICANT:
    " . strtoupper($applicant) . "
    IN FAVOR OF BENEFICIARY:
    " . strtoupper($beneficiary) . "
    FOR AN AMOUNT NOT EXCEEDING " . $currency . " " . number_format($amount, 2) . "
    EXPIRING ON " . $expiry_date . " AT OUR COUNTERS.
    
    DEMAND FOR PAYMENT UNDER THIS INSTRUMENT MUST BE ACCOMPANIED BY A
    SIGNED STATEMENT BY THE BENEFICIARY CERTIFYING THAT APPLICANT IS IN
    BREACH OF THEIR UNDERLYING OBLIGATIONS RELATING TO:
    \"" . strtoupper($purpose) . "\"
    AND THAT SUCH BREACH REMAINS UNREMEDIED.
-}";

    echo json_encode([
        'draft' => $swift_draft,
        'info' => 'Generated via local PHP standards engine.'
    ]);
    exit;
}

// Generate with Gemini API for bespoke custom banker drafting
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent?key=" . $api_key;

$prompt = "Generate a standard SWIFT MT760 SBLC (Standby Letter of Credit) Draft Spec with realistic banking clauses based on the following details:
- Applicant Name: {$applicant}
- Beneficiary Name: {$beneficiary}
- Amount: {$currency} {$amount}
- Expiry Date: {$expiry_date}
- Trade Purpose/Contract: {$purpose}
- Governing Rules: {$rules}

Format the output strictly as standard SWIFT block code (using tags like :20:, :30:, :40C:, :77C:) and add a brief, professional procedural note at the end.";

$payload = [
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ],
    "systemInstruction" => [
        "parts" => [
            ["text" => "You are an expert SWIFT standards specialist and international Trade Finance compliance officer."]
        ]
    ],
    "generationConfig" => [
        "temperature" => 0.2,
        "maxOutputTokens" => 1500
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code !== 200) {
    // If Gemini fails, return standard compliant SWIFT draft
    $swift_draft = "{4:\n:20:{$ref_num}\n:30:{$date_effect}\n:40C:{$rules}\n:77C:IRREVOCABLE STANDBY LETTER OF CREDIT FOR {$currency} " . number_format($amount, 2) . " FOR {$applicant} IN FAVOR OF {$beneficiary}.\n-}";
    echo json_encode(['draft' => $swift_draft]);
    exit;
}

$response_data = json_decode($response, true);
$draft_text = isset($response_data['candidates'][0]['content']['parts'][0]['text']) 
    ? $response_data['candidates'][0]['content']['parts'][0]['text'] 
    : 'Compilation Error. Please verify parameters.';

echo json_encode(['draft' => $draft_text]);
