<?php
require_once __DIR__ . '/_inc.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { check_post(); $_SESSION = []; session_destroy(); }
header('Location: index.php');
