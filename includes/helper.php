<?php
/**
 * Image Size Increaser - Helper functions
 * ─────────────────────────────────────────────────────────────────────
 * The actual "algorithm" this whole migration exists to hide from the
 * browser: decode the uploaded image, re-encode it at high quality in
 * the requested output format, then pad the resulting bytes with
 * trailing null bytes until the file reaches the exact target size.
 * (Trailing bytes after a valid JPEG/WebP end-of-image marker are
 * ignored by every image viewer/browser, so the padded file still
 * opens and displays normally.)
 */

declare(strict_types=1);

class ISIProcessingException extends Exception
{
}

/**
 * Issue (or reuse) the CSRF token for the current session.
 */
function isi_csrf_token(): string
{
    if (empty($_SESSION['isi_csrf_token'])) {
        $_SESSION['isi_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['isi_csrf_token'];
}

/**
 * Make sure the temp working directory exists and is not web-listable.
 */
function isi_ensure_temp_dir(): void
{
    if (!is_dir(ISI_TEMP_DIR)) {
        if (!mkdir(ISI_TEMP_DIR, 0750, true) && !is_dir(ISI_TEMP_DIR)) {
            throw new ISIProcessingException('Server storage is unavailable.');
        }
    }
}

/**
 * Build a random, non-guessable temp filename inside ISI_TEMP_DIR.
 * Never derived from the client-supplied filename.
 */
function isi_random_temp_path(string $extension): string
{
    $extension = preg_replace('/[^a-z0-9]/', '', strtolower($extension)) ?: 'tmp';
    return ISI_TEMP_DIR . bin2hex(random_bytes(16)) . '.' . $extension;
}

/**
 * Best-effort delete of a temp file. Never throws.
 */
function isi_cleanup(?string $path): void
{
    if ($path !== null && $path !== '' && is_file($path)) {
        @unlink($path);
    }
}

/**
 * Decode the source image (from a validated temp path + known MIME)
 * into a GD image resource.
 */
function isi_load_gd_image(string $path, string $mime): \GdImage
{
    $image = match ($mime) {
        'image/jpeg' => @imagecreatefromjpeg($path),
        'image/png'  => @imagecreatefrompng($path),
        'image/webp' => @imagecreatefromwebp($path),
        default       => false,
    };

    if (!$image instanceof \GdImage) {
        throw new ISIProcessingException('Could not process that image. Please try a different file.');
    }

    return $image;
}

/**
 * Re-encode a GD image resource to the requested output format and
 * return the raw encoded bytes (this is the "base size" before padding).
 */
function isi_encode_gd_image(\GdImage $image, string $outputFormat): string
{
    ob_start();
    try {
        if ($outputFormat === 'image/webp') {
            imagewebp($image, null, ISI_WEBP_QUALITY);
        } else {
            // Flatten onto white background, same as the previous
            // client-side canvas behaviour, since JPEG has no alpha channel.
            $width  = imagesx($image);
            $height = imagesy($image);
            $flat   = imagecreatetruecolor($width, $height);
            $white  = imagecolorallocate($flat, 255, 255, 255);
            imagefill($flat, 0, 0, $white);
            imagealphablending($flat, true);
            imagecopy($flat, $image, 0, 0, 0, 0, $width, $height);
            imagejpeg($flat, null, ISI_JPEG_QUALITY);
        }
        $bytes = ob_get_clean();
    } catch (\Throwable $e) {
        ob_end_clean();
        throw new ISIProcessingException('Could not encode that image.');
    }

    if ($bytes === false || $bytes === '') {
        throw new ISIProcessingException('Could not encode that image.');
    }

    return $bytes;
}

/**
 * Pad encoded image bytes with trailing null bytes until they reach
 * exactly $targetBytes. Caller must already have validated that
 * $targetBytes > strlen($encoded).
 */
function isi_pad_to_target(string $encoded, int $targetBytes): string
{
    $diff = $targetBytes - strlen($encoded);
    if ($diff <= 0) {
        throw new ISIProcessingException('Target size must be larger than the encoded image size.');
    }
    return $encoded . str_repeat("\0", $diff);
}

/**
 * Full pipeline: validated temp path + mime -> padded output bytes.
 */
function isi_process_image(string $tmpPath, string $mime, string $outputFormat, int $targetBytes): string
{
    $image = isi_load_gd_image($tmpPath, $mime);
    $encoded = isi_encode_gd_image($image, $outputFormat);

    isi_validate_target_against_base($targetBytes, strlen($encoded));

    return isi_pad_to_target($encoded, $targetBytes);
}

/**
 * Log an error server-side without leaking internals to the client.
 */
function isi_log_error(string $context, \Throwable $e): void
{
    error_log(sprintf('[image-size-increaser] %s: %s in %s:%d', $context, $e->getMessage(), $e->getFile(), $e->getLine()));
}
