<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Your Gemini API Key (replace with your own)
$apiKey = "AIzaSyD6rrrv0fwhAh9NpXQ4W5ltECOH3Nrw7bU";

// Gemini model endpoint
$apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . $apiKey;

// Read JSON body from frontend
$data = json_decode(file_get_contents("php://input"), true);

// 🧠 Updated JSON-based prompt for clean, structured roadmap output
$prompt = isset($data["prompt"]) && !empty(trim($data["prompt"]))
    ? $data["prompt"]
    : "IMPORTANT: Return ONLY valid JSON. Do NOT include markdown code fences or any surrounding text (no ```json, no backticks, no commentary).

Generate a clean, visually structured learning roadmap for the selected career role.

Return ONLY valid JSON (no markdown, no text outside JSON). Use this structure:

{
  \"title\": \"Career Title\",
  \"summary\": \"One short sentence summary\",
  \"stages\": [
    {
      \"name\": \"Stage Name\",
      \"duration\": \"Time estimate\",
      \"goal\": \"Short goal\",
      \"core_skills\": [\"Skill 1\", \"Skill 2\"],
      \"tools\": [\"Tool A\", \"Tool B\"],
      \"projects\": [
        {\"title\": \"Project Name\", \"desc\": \"1 line description\", \"level\": \"easy/medium/hard\"}
      ],
      \"resources\": [\"Short resource link or description\"]
    }
  ],
  \"career_tips\": [\"Tip 1\", \"Tip 2\"]
}

Keep sections short, clean, modern, and focused for beginners.
Make sure the JSON is valid and well formatted.
";

$requestData = [
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ]
];


// Initialize cURL
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));

// Execute and capture response
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode(["error" => "cURL error: " . curl_error($ch)]);
    exit;
}

curl_close($ch);

// Decode Gemini API response
$result = json_decode($response, true);

if (isset($result["candidates"][0]["content"]["parts"][0]["text"])) {
    $raw = $result["candidates"][0]["content"]["parts"][0]["text"];

    // Remove common fenced blocks ```json ... ``` or ``` ... ```
    $clean = preg_replace('/^\s*```(?:json)?\s*/i', '', $raw); // leading fence
    $clean = preg_replace('/\s*```\s*$/i', '', $clean);      // trailing fence

    // Also remove ~~~ fences if any
    $clean = preg_replace('/^\s*~~~(?:json)?\s*/i', '', $clean);
    $clean = preg_replace('/\s*~~~\s*$/i', '', $clean);

    // Trim leading/trailing whitespace and stray quotes
    $clean = trim($clean);

    // If model wrapped JSON inside other text, attempt extraction of the first {...} block
    if (strpos($clean, '{') !== false && strpos($clean, '}') !== false) {
        $first = strpos($clean, '{');
        $last  = strrpos($clean, '}');
        if ($first !== false && $last !== false && $last > $first) {
            $candidate = substr($clean, $first, $last - $first + 1);
            // quick JSON validity check
            json_decode($candidate);
            if (json_last_error() === JSON_ERROR_NONE) {
                $clean = $candidate;
            }
        }
    }

    echo json_encode([
        "success" => true,
        "result" => $clean
    ]);
}
 elseif (isset($result["error"]["message"])) {
    echo json_encode(["error" => $result["error"]["message"]]);
} else {
    echo json_encode(["error" => "Invalid API response", "raw" => $result]);
}
?>
