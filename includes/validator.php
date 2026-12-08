<?php
/**
 * Image Size Increaser - Validator
 * ─────────────────────────────────────────────────────────────────────
 * Pure validation functions. Every function either returns a clean,
 * normalized value or throws ISIValidationException with a safe,
 * user-facing message. Nothing here trusts the browser: MIME type,
 * extension, size and target values are all re-checked server-side
 * regardless of what the client already validated.
 */

declare(strict_types=1);

class ISIValidationException extends Exception
{
}

/**
 * Verify the CSRF token sent by the client against the one stored in
 * the session. Uses a constant-time comparison.
 */
function isi_validate_csrf(?string $token): void
{
    if (!isset($_SESSION['isi_csrf_token']) || !is_string($token) || $token === '') {
        throw new ISIValidationException('Your session has expired. Please refresh the page and try again.');
    }
    if (!hash_equals($_SESSION['isi_csrf_token'], $token)) {
        throw new ISIValidationException('Security check failed. Please refresh the page and try again.');
    }
}

/**
 * Validate the raw $_FILES['image'] entry: upload errors, size ceiling,
 * extension whitelist, and — most importantly — the file's *real* MIME
 * type sniffed from its bytes (never trust the client-supplied type).
 *
 * @return array{tmp_name:string, size:int, mime:string, ext:string}
 */
function isi_validate_uploaded_file(array $file): array
{
    if (!isset($file['error']) || is_array($file['error'])) {
        throw new ISIValidationException('Invalid upload.');
    }

    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            throw new ISIValidationException('That image is too large to upload.');
        case UPLOAD_ERR_NO_FILE:
            throw new ISIValidationException('Please select an image to upload.');
        default:
            throw new ISIValidationException('Upload failed. Please try again.');
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        // Guards against filesystem-level tampering with $_FILES.
        throw new ISIValidationException('Invalid upload.');
    }

    $size = (int) $file['size'];
    if ($size <= 0) {
        throw new ISIValidationException('That file appears to be empty.');
    }
    if ($size > ISI_MAX_UPLOAD_BYTES) {
        $maxMb = round(ISI_MAX_UPLOAD_BYTES / 1024 / 1024, 1);
        throw new ISIValidationException("Please choose an image smaller than {$maxMb} MB.");
    }

    // Extension whitelist (defense in depth; the real check is the MIME sniff below).
    $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ISI_ALLOWED_EXTENSIONS, true)) {
        throw new ISIValidationException('Please select a valid JPG, PNG, or WebP image.');
    }

    // Sniff the real MIME type from file content — never trust $file['type'].
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $realMime = $finfo ? finfo_file($finfo, $file['tmp_name']) : false;
    if (!$realMime || !in_array($realMime, ISI_ALLOWED_MIME_TYPES, true)) {
        throw new ISIValidationException('Please select a valid JPG, PNG, or WebP image.');
    }

    // Confirm GD can actually decode it as an image (rejects polyglot/corrupt files).
    $dimensions = @getimagesize($file['tmp_name']);
    if ($dimensions === false) {
        throw new ISIValidationException('Could not read that image. Please try a different file.');
    }

    return [
        'tmp_name' => $file['tmp_name'],
        'size'     => $size,
        'mime'     => $realMime,
        'ext'      => $ext,
    ];
}

/**
 * Validate and normalize the requested output format.
 */
function isi_validate_output_format(?string $format): string
{
    if (!is_string($format) || !in_array($format, ISI_ALLOWED_OUTPUT_FORMATS, true)) {
        throw new ISIValidationException('Unsupported output format.');
    }
    return $format;
}

/**
 * Validate and normalize the requested target size into bytes.
 */
function isi_validate_target_bytes(mixed $targetValue, ?string $targetUnit): int
{
    $unit = ($targetUnit === 'mb') ? 'mb' : 'kb';

    if (!is_numeric($targetValue)) {
        throw new ISIValidationException('Please enter a valid target size.');
    }
    $value = (float) $targetValue;
    if ($value <= 0) {
        throw new ISIValidationException('Please enter a valid target size.');
    }

    $bytes = (int) round($unit === 'mb' ? $value * 1024 * 1024 : $value * 1024);

    if ($bytes > ISI_MAX_TARGET_BYTES) {
        throw new ISIValidationException('Please choose a smaller target size.');
    }

    return $bytes;
}

/**
 * Confirm the target size is actually achievable relative to the
 * original / re-encoded base size.
 */
function isi_validate_target_against_base(int $targetBytes, int $baseBytes): void
{
    if ($targetBytes <= $baseBytes) {
        $baseKb = round($baseBytes / 1024, 1);
        throw new ISIValidationException("Target size must be larger than the encoded image size ({$baseKb} KB).");
    }
}
