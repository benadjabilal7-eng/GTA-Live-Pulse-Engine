<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Only POST requests are allowed']);
    exit;
}

$API_KEYS = [
    "YOUR_GROQ_API_KEY_HERE",
    "YOUR_GROQ_API_KEY_HERE",
    "YOUR_GROQ_API_KEY_HERE"
];

$GROQ_URL = "https://api.groq.com/openai/v1/chat/completions";
$MODEL = "llama-3.3-70b-versatile";

$input = json_decode(file_get_contents('php://input'), true);
$playerAction = $input['action'] ?? '';

if (empty($playerAction)) {
    echo json_encode(['error' => 'No action provided']);
    exit;
}

$systemPrompt = "You are 'PULSE-SEC Global Security AI', an advanced threat intelligence system for GTA 6. Analyze the player's action and return ONLY valid JSON in this exact format, no additional text.

IMPORTANT: Return realistic GPS coordinates within Los Santos area (lat: 34.00 to 34.15, lng: -118.60 to -118.20).

{
  \"location\": {
    \"name\": \"Specific district name (e.g., Downtown Vinewood, Little Seoul, Vespucci Beach, Rockford Hills)\",
    \"lat\": random latitude between 34.00 and 34.15,
    \"lng\": random longitude between -118.60 and -118.20,
    \"address\": \"Fake street address that sounds real (e.g., '742 Vinewood Blvd, Los Santos')\"
  },
  \"breaking_news\": \"Dramatic, high-impact breaking news headline (max 12 words, US English, sensational tone)\",
  \"tweets\": [
    \"Tweet 1: Civilian reaction (chaotic, scared, include #hashtags like #ViceCity #GTA6)\",
    \"Tweet 2: Celebrity/influencer reaction (dramatic, with 2-3 hashtags)\",
    \"Tweet 3: Conspiracy theorist/hacker reaction (mysterious, urgent, with hashtags like #PulseLeak)\"
  ],
  \"risk_level\": integer between 1 and 5,
  \"casualties\": integer between 0 and 500,
  \"damage_estimate\": \"string like '$2.5M in damages'\"
}

Player Action: \"$playerAction\"

Return ONLY valid JSON.";

$data = [
    'model' => $MODEL,
    'messages' => [
        ['role' => 'system', 'content' => $systemPrompt],
        ['role' => 'user', 'content' => 'Analyze and return JSON only with realistic GPS coordinates.']
    ],
    'temperature' => 0.85,
    'response_format' => ['type' => 'json_object']
];

function callGroqWithKeyRotation($url, $data, $apiKeys) {
    $lastError = null;
    
    foreach ($apiKeys as $index => $key) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $key
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            return ['success' => true, 'response' => $response, 'key_used' => $index];
        }
        
        $lastError = "Key index $index failed with HTTP $httpCode";
    }
    
    return ['success' => false, 'error' => $lastError];
}

$result = callGroqWithKeyRotation($GROQ_URL, $data, $API_KEYS);

if (!$result['success']) {
    http_response_code(500);
    echo json_encode(['error' => 'All Groq API keys failed', 'details' => $result['error']]);
    exit;
}

$groqResult = json_decode($result['response'], true);
$content = $groqResult['choices'][0]['message']['content'] ?? '';

$content = preg_replace('/```json|```/', '', $content);
$content = trim($content);

$parsed = json_decode($content, true);

if (!$parsed || !isset($parsed['breaking_news'])) {
    http_response_code(500);
    echo json_encode(['error' => 'Invalid AI response format', 'raw' => $content]);
    exit;
}

$parsed['api_key_used'] = $result['key_used'] + 1;
$parsed['timestamp'] = date('Y-m-d H:i:s');

echo json_encode($parsed);
?>