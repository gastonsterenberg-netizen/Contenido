<?php
$key = "AIzaSyB4J9V2qH3-kTIx62SqAbjxLTtBb5SkAHQ";
$url = "https://generativelanguage.googleapis.com/v1beta/models?key=" . $key;
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
if (isset($data['models'])) {
    foreach ($data['models'] as $model) {
        if(strpos($model['name'], 'gemini') !== false || strpos($model['name'], 'imagen') !== false) {
             echo $model['name'] . "\n";
        }
    }
}
