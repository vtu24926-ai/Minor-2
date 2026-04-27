<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Security: Both patient and doctor can access
if (!is_logged_in()) {
    header("Location: index.php");
    exit();
}

if (empty($_GET['room'])) {
    die("Invalid room");
}

$room = preg_replace("/[^a-zA-Z0-9_\-]/", "", $_GET['room']);

$user = get_logged_in_user();
$name = urlencode($user['fullname']);

// Fully configured working Jitsi URL for 8x8.vc
$url = "https://8x8.vc/" . $room . 
    "#userInfo.displayName=\"" . $name . "\"" . 
    "&config.prejoinPageEnabled=false" . 
    "&config.requireDisplayName=false" . 
    "&config.startWithAudioMuted=false" . 
    "&config.startWithVideoMuted=false" . 
    "&config.enableWelcomePage=false";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Telemedicine Video Consult</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            background-color: #000;
            overflow: hidden;
            font-family: sans-serif;
        }
        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        .leave-btn {
            position: absolute;
            bottom: 30px;
            right: 30px;
            background-color: #ef4444;
            color: #fff;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            z-index: 9999;
            transition: 0.3s;
        }
        .leave-btn:hover {
            background-color: #dc2626;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <a href="javascript:history.back()" class="leave-btn">Leave Call</a>
    <iframe src="<?php echo $url; ?>" allow="camera; microphone; fullscreen; display-capture; autoplay"></iframe>
</body>
</html>
