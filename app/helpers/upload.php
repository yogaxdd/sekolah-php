<?php
/**
 * Upload Helper Functions
 */

/**
 * Upload image file
 * @param array $file $_FILES array
 * @param string $module Module name (news, gallery, teachers, etc)
 * @param bool $createThumbnail Whether to create thumbnail
 * @return array ['success' => bool, 'path' => string, 'error' => string]
 */
function uploadImage($file, $module, $createThumbnail = true) {
    // Check if file was uploaded
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['success' => false, 'error' => 'Tidak ada file yang diupload'];
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Error saat upload file'];
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'error' => 'Ukuran file terlalu besar (max ' . formatFileSize(MAX_FILE_SIZE) . ')'];
    }
    
    // Check file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
        return ['success' => false, 'error' => 'Tipe file tidak diizinkan. Hanya JPG, PNG, GIF, WEBP'];
    }
    
    // Create upload directory if not exists
    $uploadDir = UPLOAD_PATH . '/' . $module;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Generate unique filename
    $extension = getFileExtension($file['name']);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . '/' . $filename;
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => false, 'error' => 'Gagal menyimpan file'];
    }
    
    // Create thumbnail if requested and GD is available
    if ($createThumbnail && extension_loaded('gd')) {
        $thumbnailCreated = createThumbnail($filepath, $uploadDir . '/thumb_' . $filename);
        // If thumbnail creation fails, it's okay, we still have the original
    }
    
    // Return relative path
    $relativePath = $module . '/' . $filename;
    return ['success' => true, 'path' => $relativePath];
}

/**
 * Upload document file
 * @param array $file $_FILES array
 * @param string $module Module name
 * @return array ['success' => bool, 'path' => string, 'error' => string]
 */
function uploadDocument($file, $module = 'documents') {
    // Check if file was uploaded
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['success' => false, 'error' => 'Tidak ada file yang diupload'];
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Error saat upload file'];
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE * 2) { // Allow larger files for documents
        return ['success' => false, 'error' => 'Ukuran file terlalu besar'];
    }
    
    // Check file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, ALLOWED_DOC_TYPES)) {
        return ['success' => false, 'error' => 'Tipe file tidak diizinkan. Hanya PDF, DOC, DOCX, XLS, XLSX'];
    }
    
    // Create upload directory if not exists
    $uploadDir = UPLOAD_PATH . '/' . $module;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Generate unique filename
    $extension = getFileExtension($file['name']);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . '/' . $filename;
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => false, 'error' => 'Gagal menyimpan file'];
    }
    
    // Return relative path
    $relativePath = $module . '/' . $filename;
    return ['success' => true, 'path' => $relativePath];
}

/**
 * Create thumbnail from image
 * @param string $source Source image path
 * @param string $destination Thumbnail path
 * @param int $width Thumbnail width
 * @param int $height Thumbnail height
 * @return bool
 */
function createThumbnail($source, $destination, $width = 300, $height = 200) {
    // Check if GD extension is loaded
    if (!extension_loaded('gd')) {
        return false;
    }
    
    // Get image info
    $imageInfo = getimagesize($source);
    if (!$imageInfo) {
        return false;
    }
    
    list($origWidth, $origHeight, $imageType) = $imageInfo;
    
    // Create image resource based on type
    switch ($imageType) {
        case IMAGETYPE_JPEG:
            $sourceImage = imagecreatefromjpeg($source);
            break;
        case IMAGETYPE_PNG:
            $sourceImage = imagecreatefrompng($source);
            break;
        case IMAGETYPE_GIF:
            $sourceImage = imagecreatefromgif($source);
            break;
        case IMAGETYPE_WEBP:
            // Check if WebP support is available
            if (function_exists('imagecreatefromwebp')) {
                $sourceImage = imagecreatefromwebp($source);
            } else {
                // WebP not supported, skip thumbnail creation
                return false;
            }
            break;
        default:
            return false;
    }
    
    // Calculate aspect ratio
    $aspectRatio = $origWidth / $origHeight;
    
    if ($width / $height > $aspectRatio) {
        $width = $height * $aspectRatio;
    } else {
        $height = $width / $aspectRatio;
    }
    
    // Create thumbnail
    $thumbnail = imagecreatetruecolor($width, $height);
    
    // Preserve transparency for PNG and GIF
    if ($imageType == IMAGETYPE_PNG || $imageType == IMAGETYPE_GIF) {
        imagealphablending($thumbnail, false);
        imagesavealpha($thumbnail, true);
        $transparent = imagecolorallocatealpha($thumbnail, 255, 255, 255, 127);
        imagefilledrectangle($thumbnail, 0, 0, $width, $height, $transparent);
    }
    
    // Resize image
    imagecopyresampled($thumbnail, $sourceImage, 0, 0, 0, 0, $width, $height, $origWidth, $origHeight);
    
    // Save thumbnail based on type
    switch ($imageType) {
        case IMAGETYPE_JPEG:
            imagejpeg($thumbnail, $destination, 90);
            break;
        case IMAGETYPE_PNG:
            imagepng($thumbnail, $destination, 9);
            break;
        case IMAGETYPE_GIF:
            imagegif($thumbnail, $destination);
            break;
        case IMAGETYPE_WEBP:
            // Check if WebP support is available
            if (function_exists('imagewebp')) {
                imagewebp($thumbnail, $destination, 90);
            } else {
                // Fallback to JPEG if WebP not supported
                imagejpeg($thumbnail, $destination, 90);
            }
            break;
    }
    
    // Free memory
    imagedestroy($sourceImage);
    imagedestroy($thumbnail);
    
    return true;
}

/**
 * Delete uploaded file
 * @param string $path Relative path from uploads directory
 * @return bool
 */
function deleteUploadedFile($path) {
    if (empty($path)) {
        return false;
    }
    
    $fullPath = UPLOAD_PATH . '/' . $path;
    
    if (file_exists($fullPath)) {
        unlink($fullPath);
        
        // Also delete thumbnail if exists
        $dir = dirname($fullPath);
        $filename = basename($fullPath);
        $thumbPath = $dir . '/thumb_' . $filename;
        
        if (file_exists($thumbPath)) {
            unlink($thumbPath);
        }
        
        return true;
    }
    
    return false;
}

/**
 * Get thumbnail path
 * @param string $path Original image path
 * @return string
 */
function getThumbnailPath($path) {
    if (empty($path)) {
        return '';
    }
    
    $dir = dirname($path);
    $filename = basename($path);
    $thumbPath = $dir . '/thumb_' . $filename;
    
    // Check if thumbnail exists
    if (file_exists(UPLOAD_PATH . '/' . $thumbPath)) {
        return $thumbPath;
    }
    
    // Return original if thumbnail doesn't exist
    return $path;
}
