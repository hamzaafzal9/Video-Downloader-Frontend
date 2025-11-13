<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

if (!isset($_GET["url"]) || empty($_GET["url"])) {
    echo json_encode(["error" => "No video URL provided."]);
    exit;
}

$url = $_GET["url"];

function fetch_api($api_url) {
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "User-Agent: Mozilla/5.0\r\n"
        ]
    ];
    $context = stream_context_create($opts);
    return file_get_contents($api_url, false, $context);
}

if (strpos($url, "tiktok.com") !== false) {
    // TikTok via TikMate API
    $apiUrl = "https://api.tikmate.app/api/lookup?url=" . urlencode($url);
    $response = fetch_api($apiUrl);

    if ($response) {
        $data = json_decode($response, true);
        if (isset($data["video_url"])) {
            echo json_encode(["video_url" => $data["video_url"]]);
            exit;
        }
    }
    echo json_encode(["error" => "Could not fetch TikTok video link."]);
    exit;
}

elseif (strpos($url, "facebook.com") !== false || strpos($url, "fb.watch") !== false) {
    // Facebook via SaveFrom proxy API
    $apiUrl = "https://snapinsta.app/action.php?url=" . urlencode($url);
    $response = fetch_api($apiUrl);

    if ($response && strpos($response, "https") !== false) {
        preg_match('/https[^"]+mp4/', $response, $matches);
        if (!empty($matches[0])) {
            echo json_encode(["video_url" => $matches[0]]);
            exit;
        }
    }

    echo json_encode(["error" => "Could not fetch Facebook video link."]);
    exit;
}

else {
    echo json_encode(["error" => "Invalid or unsupported URL."]);
}
?>
