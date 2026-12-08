<?php
/**
 * API: Image Size Increaser
 * ─────────────────────────────────────────────────────────────────────
 * Accepts an image upload + target size, performs the ENTIRE size-
 * increase algorithm server-side (decode -> re-encode -> pad to exact
 * byte count), and streams the result back for download.
 *
 * The browser never sees the algorithm — only:
 *   fetch('/api/image-size-increaser.php', { method: 'POST', body: formData })
 *
 * Request  : multipart/form-data
 *   image        (file)   the source image
 *   target_value (number) numeric target size
 *   target_unit  (string) "kb" | "mb"
 *   format       (string) "image/jpeg" | "image/webp"
 *   csrf_token   (string) token issued to the page via isi_csrf_token()
 *
 * Success response: 200, binary image bytes, Content-Disposition: attachment
 * Error response  : JSON { "error": "message" } with an appropriate 4xx/5xx status
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/validator.php';
require_once __DIR__ . '/../includes/helper.php';

// ── Baseline hardening ────────────────────────────────────────────────
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Cache-Control: no-store');
header('Referrer-Policy: same-origin');

/**
 * Send a JSON error and stop. Never echoes exception internals.
 */
function isi_fail(int $status, string $message): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => $message]);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    isi_fail(405, 'Method not allowed.');
}

// Same-origin check (defense in depth alongside the CSRF token below).
$origin = $_SERVER['HTTP_ORIGIN'] ?? $_SERVER['HTTP_REFERER'] ?? '';
if ($origin !== '') {
    $originHost = parse_url($origin, PHP_URL_HOST);
    $originPort = parse_url($origin, PHP_URL_PORT);
    $originAuthority = $originPort ? "{$originHost}:{$originPort}" : $originHost;
    $requestHost = $_SERVER['HTTP_HOST'] ?? '';
    if ($originHost !== null && $originAuthority !== $requestHost && $originHost !== $requestHost) {
        isi_fail(403, 'Cross-origin request blocked.');
    }
}

$tmpInputPath = null;

// Registered as soon as we know the path, so cleanup runs on ANY exit path -
// including isi_fail()'s exit; calls, which would otherwise skip a
// try/finally block (exit() does not unwind pending finally blocks in PHP).
register_shutdown_function(static function () use (&$tmpInputPath): void {
    isi_cleanup($tmpInputPath);
});

try {
    isi_validate_csrf($_POST['csrf_token'] ?? null);

    if (!isset($_FILES['image'])) {
        throw new ISIValidationException('Please select an image to upload.');
    }

    $file         = isi_validate_uploaded_file($_FILES['image']);
    $outputFormat = isi_validate_output_format($_POST['format'] ?? null);
    $targetBytes  = isi_validate_target_bytes($_POST['target_value'] ?? null, $_POST['target_unit'] ?? null);

    // Move the upload into our own random-named temp file. From this point
    // on we never touch PHP's original upload tmp path again.
    isi_ensure_temp_dir();
    $tmpInputPath = isi_random_temp_path($file['ext']);
    if (!move_uploaded_file($file['tmp_name'], $tmpInputPath)) {
        throw new ISIProcessingException('Could not store the upload for processing.');
    }

    $originalSize = $file['size'];
    $outputBytes  = isi_process_image($tmpInputPath, $file['mime'], $outputFormat, $targetBytes);

    $extension = $outputFormat === 'image/webp' ? 'webp' : 'jpg';
    $downloadName = 'increased_' . round(strlen($outputBytes) / 1024, 1) . 'KB.' . $extension;
    $downloadName = preg_replace('/[^A-Za-z0-9._-]/', '', $downloadName) ?: ('increased.' . $extension);

    header('Content-Type: ' . $outputFormat);
    header('Content-Length: ' . strlen($outputBytes));
    header('Content-Disposition: attachment; filename="' . $downloadName . '"');
    header('X-Original-Size: ' . $originalSize);
    header('X-Output-Size: ' . strlen($outputBytes));
    echo $outputBytes;
} catch (ISIValidationException $e) {
    isi_fail(422, $e->getMessage());
} catch (ISIProcessingException $e) {
    isi_log_error('processing', $e);
    isi_fail(500, $e->getMessage());
} catch (\Throwable $e) {
    isi_log_error('unexpected', $e);
    isi_fail(500, 'Something went wrong. Please try again.');
}
