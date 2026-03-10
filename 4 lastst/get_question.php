<?php
include "config.php";

$skill = $_GET['skill'] ?? 'Python';

$prompt = $prompt = "Generate an easy True or False technical question that tests $skill skills. The question should be based on logic or concept understanding, not code. Just return a JSON object with the following format (no explanation or reasoning): {\"question\": \"...\", \"answer\": true or false}.";
;

$curl = curl_init();

curl_setopt_array($curl, [
  CURLOPT_URL => "https://openrouter.ai/api/v1/chat/completions",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_POST => true,
  CURLOPT_HTTPHEADER => [
    "Content-Type: application/json",
    "Authorization: Bearer $OPENROUTER_API_KEY",
    "HTTP-Referer: $REFERER"
  ],
  CURLOPT_POSTFIELDS => json_encode([
    "model" => "mistralai/mistral-7b-instruct",
    "messages" => [
      ["role" => "user", "content" => $prompt]
    ]
  ])
]);

$response = curl_exec($curl);
curl_close($curl);

$data = json_decode($response, true);
$question = $data['choices'][0]['message']['content'] ?? "لم يتم توليد سؤال.";

echo json_encode(["question" => $question]);
