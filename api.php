<?php

$apiUrl = "https://yourleads.org/api/affiliates/v2/leads";
$apiToken = "808t3zk1rxumnpdesxwi1svqwbhzvkg39";

function get_client_ip(): string
{
    $keys = [
        'HTTP_CLIENT_IP',
        'HTTP_X_FORWARDED_FOR',
        'HTTP_X_FORWARDED',
        'HTTP_X_CLUSTER_CLIENT_IP',
        'HTTP_FORWARDED_FOR',
        'HTTP_FORWARDED',
        'REMOTE_ADDR'
    ];

    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $ipList = $_SERVER[$key];
            foreach (preg_split('/[,;\\s]+/', $ipList) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
            foreach (preg_split('/[,;\\s]+/', $ipList) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
    }

    return '0.0.0.0';
}

function generate_password(int $length = 12): string
{
    $length = max(8, min(64, $length));
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()-_=+[]{}<>?,.:';
    $charsLen = strlen($chars);
    $bytes = random_bytes($length);
    $result = '';
    for ($i = 0; $i < $length; $i++) {
        $idx = ord($bytes[$i]) % $charsLen;
        $result .= $chars[$idx];
    }
    return $result;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $ip = get_client_ip();

    $password = $_POST['password'] ?? generate_password(12);

    $domain = $_SERVER["HTTP_X_FORWARDED_HOST"]
        ?? $_SERVER["HTTP_X_HOST"]
        ?? $_SERVER["HTTP_HOST"]
        ?? $_SERVER["SERVER_NAME"]
        ?? 'unknown-host';

    $browserLang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? null, 0, 2);

    $lang = "pl";

    $leadData = [
        "ip" => $ip,
        // optional
        "country_code" => isset($_POST['country']) ? strtoupper(trim($_POST['country'])) : null,
        "lead_language" => $lang,
        // Lead profile items
        "email" => $_POST['email'] ?? null,
        "first_name" => $_POST['name'] ?? null,
        "last_name" => $_POST['lastname'] ?? null,
        "password" => $password,
        "phone" => ($_POST["phonecc"] ?? "") . ($_POST["phone"] ?? null),
        "aff_sub" => $_POST['subid'] ?? null,
        "aff_sub3" => "Szlak Polorex",
        "aff_sub5" => $lang,
        "aff_sub6" => $_POST['utm_source'] ?? null,
        "aff_sub7" => $domain,
        "aff_sub11" => $_POST['comment'] ?? null,
        "aff_sub12" => $_POST['utm_campaign'] ?? null,
        "affiliate_id" => 41,
    
    'aff_sub19' => $_POST['fbclid'] ?? '',
    'aff_sub21' => $_POST['pixel'] ?? '',
    'aff_sub22' => $_SERVER['HTTP_USER_AGENT'] ?? '',
];


    $leadData = array_filter($leadData, function ($v) {
        return !($v === null || $v === '');
    });

    $jsonPayload = json_encode($leadData, JSON_UNESCAPED_UNICODE);

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: $apiToken",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    $decoded = json_decode($response, true);

    if ($httpCode === 200 && isset($decoded['lead_uuid'])) {
        $autoLoginUrl = urlencode($decoded['auto_login_url'] ?? '');
        header("Location: success.php?url={$autoLoginUrl}");
        exit;
    }

    include 'success.php';
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header('Content-Type: text/plain; charset=utf-8');
    echo "Method not allowed. Use POST.";
}
