<?php

class UrlHelper {
    public static function isValidUrl($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    public static function normalizeUrl($url) {
        $url = trim($url);
        
        if (empty($url)) {
            return false;
        }
        
        if (!preg_match('~^(?:f|ht)tps?://~i', $url)) {
            $url = 'http://' . $url;
        }
        
        return self::isValidUrl($url) ? $url : false;
    }

    public static function getDomain($url) {
        $parsed = parse_url($url);
        return $parsed['host'] ?? '';
    }

    public static function getFaviconUrl($url) {
        $domain = self::getDomain($url);
        return "https://www.google.com/s2/favicons?domain={$domain}&sz=32";
    }

    public static function fetchTitle($url) {
        try {
            $html = @file_get_contents($url);
            if ($html === false) {
                return '';
            }
            
            if (preg_match('/<title>(.*?)<\/title>/i', $html, $matches)) {
                return trim($matches[1]);
            }
        } catch (Exception $e) {
            // Silently fail
        }
        
        return '';
    }

    public static function fetchDescription($url) {
        try {
            $html = @file_get_contents($url);
            if ($html === false) {
                return '';
            }
            
            if (preg_match('/<meta name="description" content="(.*?)"/i', $html, $matches)) {
                return trim($matches[1]);
            }
            
            if (preg_match('/<meta property="og:description" content="(.*?)"/i', $html, $matches)) {
                return trim($matches[1]);
            }
        } catch (Exception $e) {
            // Silently fail
        }
        
        return '';
    }

    public static function isUrlAccessible($url) {
        $headers = @get_headers($url);
        if ($headers === false) {
            return false;
        }
        
        return strpos($headers[0], '200') !== false;
    }

    public static function shortenUrl($url, $length = 50) {
        if (strlen($url) <= $length) {
            return $url;
        }
        
        return substr($url, 0, $length - 3) . '...';
    }
}