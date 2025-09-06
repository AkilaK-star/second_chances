<?php
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
$userMessage = $data["message"] ?? "";

$apiKey = "AIzaSyCEUdC92ozmDXl98VQz8Gqa4BQ5nmCPpvk"; // Replace with real key

$projectContext = "You are a helpful assistant for the Second Chances reintegration platform.  
- Ex-prisoners can register, build profiles, apply for jobs, join courses, and share stories.  
- Employers can post jobs, review applications, and connect with candidates.  
- NGOs can list programs, mentorship, and mental health support.  
- The platform provides recommendations, progress tracking, and guidance.  
Your job is to answer questions, guide users, and explain how to use the system.
";

$ch = curl_init("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=$apiKey");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
  "contents" => [[
    "role" => "user",
    "parts" => [["text" => $projectContext . "\nUser: " . $userMessage]]
  ]]
]));

$response = curl_exec($ch);
curl_close($ch);

error_log($response); // log raw response

$result = json_decode($response, true);
$reply = $result["candidates"][0]["content"]["parts"][0]["text"] ?? "Gemini returned no reply. Check API key or quota.";

echo json_encode(["reply" => $reply]);