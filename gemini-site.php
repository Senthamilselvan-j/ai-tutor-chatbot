<?php
header('Content-Type: application/json');
$apiKey = "AIzaSyC4yJWEN3-1M3bNoyREQ51ISFF2nIN8s90";
if (!$apiKey) { http_response_code(500); echo json_encode(['code'=>'API key not set']); exit; }
$input = json_decode(file_get_contents('php://input'), true);
$prompt = $input['prompt'] ?? '';
$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key='.$apiKey;
$payload = [ 'contents'=>[[ 'parts'=>[[ 'text'=>'Generate ONLY complete HTML+CSS code. No explanation.\nWebsite: '.$prompt ]] ]] ];
$ch = curl_init($url);
curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_HTTPHEADER=>['Content-Type: application/json'],CURLOPT_POSTFIELDS=>json_encode($payload)]);
$res = curl_exec($ch); curl_close($ch);
$j = json_decode($res,true);
$code = $j['candidates'][0]['content']['parts'][0]['text'] ?? 'No code';
echo json_encode(['code'=>$code]);
