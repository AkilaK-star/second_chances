<?php
// Sanitize input
function sanitize($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Redirect
function redirect($url) {
    header("Location: $url");
    exit();
}
