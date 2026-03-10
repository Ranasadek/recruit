<?php
include "config.php";

$input = json_decode(file_get_contents("php://input"), true);
$skill = $input['skill'] ?? '';
$question = $input['question'] ?? '';
$user_answer = $input['user_answer'] ?? '';

// Check if the user answer is empty
if (empty(trim($user_answer))) {
    echo json_encode([
        "result" => "Unanswered",
        "explanation" => "You didn't answer the question.",
        "correct_answer" => "" // No correct answer to provide if unanswered
    ]);
    exit; // Stop further execution
}

$prompt = <<<EOT
You are a strict evaluator for a coding test in "$skill".

Evaluate the user's answer to the following question.

Question:
$question

User's Answer:
$user_answer

Instructions:
- First line: respond ONLY with "Correct" or "Incorrect".
- Second line: if the answer is Incorrect, explain WHY it's incorrect briefly.
- Third line: if the answer is Incorrect, provide the correct answer.
- If the answer is correct, don't include explanation or correct answer.

Format your response exactly like:
Correct
Incorrect
<Reason here>
<Correct answer here>
EOT;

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
$content = trim($data['choices'][0]['message']['content'] ?? "لم يتم التقييم.");
$lines = explode("\n", $content);

$result = trim($lines[0]);
$explanation = isset($lines[1]) ? trim($lines[1]) : '';
$correctAnswer = isset($lines[2]) ? trim($lines[2]) : '';

echo json_encode([
  "result" => $result,
  "explanation" => $explanation,
  "correct_answer" => $correctAnswer
]);