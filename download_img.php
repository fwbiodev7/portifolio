<?php
$url = 'https://upload.wikimedia.org/wikipedia/en/f/f4/Metallica_-_Ride_the_Lightning_cover.jpg';
$options = [
    'http' => [
        'method' => 'GET',
        'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"
    ],
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
    ]
];
$context = stream_context_create($options);
$data = file_get_contents($url, false, $context);
if ($data !== false) {
    file_put_contents(__DIR__ . '/uploads/storm_bg.jpg', $data);
    echo "Success\n";
} else {
    echo "Fail\n";
}
?>
