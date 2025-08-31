<?php

class Security {
    
    // Sanitize input data
    public static function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitizeInput'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    // Validate email
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    // Validate phone number (basic)
    public static function validatePhone($phone) {
        return preg_match('/^[\+]?[0-9\s\-\(\)]{10,}$/', $phone);
    }

    // Rate limiting check
    public static function checkRateLimit($identifier, $maxAttempts = 5, $timeWindow = 300) {
        session_start();
        $key = 'rate_limit_' . md5($identifier);
        $now = time();
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = ['count' => 1, 'first_attempt' => $now];
            return true;
        }

        $data = $_SESSION[$key];
        
        // Reset if time window passed
        if ($now - $data['first_attempt'] > $timeWindow) {
            $_SESSION[$key] = ['count' => 1, 'first_attempt' => $now];
            return true;
        }

        // Check if limit exceeded
        if ($data['count'] >= $maxAttempts) {
            return false;
        }

        // Increment counter
        $_SESSION[$key]['count']++;
        return true;
    }

    // Generate secure password hash
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    // Verify password
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    // Generate secure random token
    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length));
    }

    // Validate file upload
    public static function validateFileUpload($file, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'], $maxSize = 5242880) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['valid' => false, 'error' => 'File upload error'];
        }

        if ($file['size'] > $maxSize) {
            return ['valid' => false, 'error' => 'File too large'];
        }

        $fileInfo = pathinfo($file['name']);
        $extension = strtolower($fileInfo['extension'] ?? '');

        if (!in_array($extension, $allowedTypes)) {
            return ['valid' => false, 'error' => 'Invalid file type'];
        }

        // Additional security check
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = [
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png' => ['png'],
            'image/gif' => ['gif']
        ];

        $validMime = false;
        foreach ($allowedMimes as $mime => $extensions) {
            if ($mimeType === $mime && in_array($extension, $extensions)) {
                $validMime = true;
                break;
            }
        }

        if (!$validMime) {
            return ['valid' => false, 'error' => 'Invalid file format'];
        }

        return ['valid' => true];
    }

    // Clean filename for uploads
    public static function cleanFilename($filename) {
        $pathinfo = pathinfo($filename);
        $name = preg_replace('/[^a-zA-Z0-9_-]/', '_', $pathinfo['filename']);
        $extension = $pathinfo['extension'] ?? '';
        return $name . '.' . $extension;
    }

    // Log security events
    public static function logSecurityEvent($event, $details = []) {
        $logData = [
            'timestamp' => date('Y-m-d H:i:s'),
            'event' => $event,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'details' => $details
        ];
        
        error_log('SECURITY: ' . json_encode($logData));
    }
}
?>
