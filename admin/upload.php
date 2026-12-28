<?php
require_once __DIR__ . '/_inc.php';
header('Content-Type: application/json; charset=utf-8');
function up_out(bool $ok, string $x): void { echo json_encode($ok ? ['ok' => true, 'path' => $x] : ['ok' => false, 'message' => $x]); exit; }
if (!me() || (int)me()['must_change']) up_out(false, 'Please log in again.');
if (!$_POST && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) up_out(false, 'The file is larger than your hosting allows (' . ini_get('post_max_size') . '). For videos, use a YouTube link instead.');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok($_POST['csrf'] ?? '')) up_out(false, 'Session expired. Please refresh the page.');
if (!can('content') && !can('schools') && !can('gallery') && !can('blog') && !is_super()) up_out(false, 'You do not have access to upload pictures.');
$f = $_FILES['file'] ?? null;
if (!$f || !is_string($f['tmp_name'] ?? null)) up_out(false, 'No file was received.');
if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE || $f['size'] > (($_POST['kind'] ?? '') === 'video' ? 100 : 6) * 1024 * 1024) up_out(false, ($_POST['kind'] ?? '') === 'video' ? 'The video is larger than your hosting allows (' . ini_get('upload_max_filesize') . '). Please use a YouTube link instead.' : 'The picture is too large. Please use one under 6 MB.');
if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) up_out(false, 'The upload failed. Please try again.');
// the type is read from the file itself, never from its name
$ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'][@getimagesize($f['tmp_name'])[2] ?? 0] ?? '';
if (($_POST['kind'] ?? '') === 'video') {
    $head = (string)file_get_contents($f['tmp_name'], false, null, 0, 12);
    $ext = substr($head, 4, 4) === 'ftyp' ? 'mp4' : (substr($head, 0, 4) === "\x1A\x45\xDF\xA3" ? 'webm' : '');
    if ($ext === '') up_out(false, 'Please upload an MP4 or WEBM video, or use a YouTube link.');
}
if ($ext === '') up_out(false, 'Please upload a JPG, PNG, WEBP or GIF picture.');
$dir = 'uploads/' . date('Y/m');
if (!is_dir(__DIR__ . '/../' . $dir) && !@mkdir(__DIR__ . '/../' . $dir, 0755, true)) up_out(false, 'Please make the uploads folder writable (755 or 775).');
$path = $dir . '/' . date('dHis') . '-' . bin2hex(random_bytes(5)) . '.' . $ext;
if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/../' . $path)) up_out(false, 'Please make the uploads folder writable (755 or 775).');
@chmod(__DIR__ . '/../' . $path, 0644);
log_action('Uploaded file ' . basename($path));
up_out(true, $path);
