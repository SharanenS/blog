<?php
// General helpers for the application
if (session_status() === PHP_SESSION_NONE) session_start();

/**
 * Try to fetch a reliable internet time (unix timestamp).
 * Uses worldtimeapi.org JSON endpoint, falling back to reading the Date header from a known host.
 * Returns integer unix timestamp on success, or false on failure.
 */
function fetch_internet_time() {
  // prefer a JSON API that provides unixtime
  $endpoints = [
    'https://worldtimeapi.org/api/ip',
    'https://worldtimeapi.org/api/timezone/Etc/UTC',
  ];

  // try JSON endpoints first using cURL if available
  foreach ($endpoints as $url) {
    if (function_exists('curl_init')) {
      $ch = curl_init($url);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_TIMEOUT, 5);
      curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
      $res = curl_exec($ch);
      $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
      curl_close($ch);
      if ($res !== false && $code >= 200 && $code < 300) {
        $json = @json_decode($res, true);
        if (is_array($json)) {
          if (!empty($json['unixtime'])) return (int)$json['unixtime'];
          if (!empty($json['unixtime'])) return (int)$json['unixtime'];
          if (!empty($json['datetime'])) {
            $t = strtotime($json['datetime']);
            if ($t !== false) return $t;
          }
        }
      }
    } else {
      // no cURL: try file_get_contents with stream context
      $opts = ['http'=>['method'=>'GET','timeout'=>5]];
      $ctx = stream_context_create($opts);
      $res = @file_get_contents($url, false, $ctx);
      if ($res !== false) {
        $json = @json_decode($res, true);
        if (is_array($json)) {
          if (!empty($json['unixtime'])) return (int)$json['unixtime'];
          if (!empty($json['datetime'])) {
            $t = strtotime($json['datetime']);
            if ($t !== false) return $t;
          }
        }
      }
    }
  }

  // fallback: get Date header from a well-known host (google)
  $hosts = ['https://www.google.com', 'https://www.cloudflare.com'];
  foreach ($hosts as $h) {
    // try cURL to get headers
    if (function_exists('curl_init')) {
      $ch = curl_init($h);
      curl_setopt($ch, CURLOPT_NOBODY, true);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_HEADER, true);
      curl_setopt($ch, CURLOPT_TIMEOUT, 5);
      curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
      $res = curl_exec($ch);
      curl_close($ch);
      if ($res !== false) {
        if (preg_match('/\r\nDate:\s*(.+)\r\n/i', $res, $m)) {
          $t = strtotime(trim($m[1]));
          if ($t !== false) return $t;
        }
      }
    } else {
      // try get_headers
      $headers = @get_headers($h, 1);
      if ($headers !== false) {
        if (!empty($headers['Date'])) {
          $t = strtotime($headers['Date']);
          if ($t !== false) return $t;
        }
      }
    }
  }

  return false;
}

/**
 * Return a reliable "now" timestamp using cached internet time offset.
 * Caches the offset (internet_time - server_time) in session for $ttl seconds.
 */
function get_time_now() {
  $ttl = 300; // cache seconds (5 minutes)
  if (!empty($_SESSION['internet_time_offset_ts']) && (time() - $_SESSION['internet_time_offset_ts'] < $ttl) && isset($_SESSION['internet_time_offset'])) {
    return time() + (int)$_SESSION['internet_time_offset'];
  }

  $internet = fetch_internet_time();
  if ($internet !== false) {
    $offset = $internet - time();
    $_SESSION['internet_time_offset'] = $offset;
    $_SESSION['internet_time_offset_ts'] = time();
    return $internet;
  }

  // final fallback
  return time();
}

/**
 * Format a datetime as a concise "time ago" label using internet-backed now.
 */
function format_time_ago($when) {
  if (!$when) return '';
  if ($when instanceof DateTime) {
    $ts = $when->getTimestamp();
  } elseif (is_numeric($when)) {
    $ts = (int)$when;
  } else {
    $ts = strtotime($when);
    if ($ts === false) return htmlspecialchars($when);
  }

  $now = get_time_now();
  $diff = $now - $ts;
  if ($diff < 0) $diff = 0;

  if ($diff < 60) return 'just now';
  if ($diff < 3600) {
    $m = (int)floor($diff / 60);
    return $m . ' min' . ($m === 1 ? '' : 's') . ' ago';
  }
  if ($diff < 86400) {
    $h = (int)floor($diff / 3600);
    return $h . ' hour' . ($h === 1 ? '' : 's') . ' ago';
  }
  if ($diff < 604800) {
    $d = (int)floor($diff / 86400);
    return $d . ' day' . ($d === 1 ? '' : 's') . ' ago';
  }

  return date('M j, Y', $ts);
}

/**
 * Convert a name string to title case (first letter of each word uppercase).
 * Uses multibyte-safe functions when available.
 */
function title_case($s) {
  if ($s === null) return '';
  // normalize to lowercase first to avoid SHOUTY names
  if (function_exists('mb_strtolower')) {
    $s = mb_strtolower($s, 'UTF-8');
    return mb_convert_case($s, MB_CASE_TITLE, 'UTF-8');
  }
  $s = strtolower($s);
  return ucwords($s);
}

/**
 * Convenience: title-case then escape for HTML output.
 */
function title_case_html($s) {
  return htmlspecialchars(title_case($s), ENT_QUOTES, 'UTF-8');
}

/**
 * Return an avatar src URL. Prefer explicit uploaded avatar; otherwise return a Gravatar 'mp' placeholder.
 * $avatar may already be a full URL or a path; accept null.
 */
function avatar_src($avatar = null, $size = 40) {
  if (!empty($avatar)) {
    // if avatar looks like a relative path (starts with /), return as-is; otherwise escape
    return htmlspecialchars($avatar, ENT_QUOTES, 'UTF-8');
  }
  // fallback to Gravatar mystery-person image
  $s = (int)$size;
  return 'https://www.gravatar.com/avatar/?d=mp&s=' . $s;
}

/**
 * Return an HTML img tag for an avatar (safe-escaped). Use small circular style by default.
 */
function avatar_img_html($avatar = null, $size = 40, $alt = 'avatar', $class = 'avatar-sm') {
  $src = avatar_src($avatar, $size);
  $a = htmlspecialchars($alt, ENT_QUOTES, 'UTF-8');
  $c = htmlspecialchars($class, ENT_QUOTES, 'UTF-8');
  return sprintf('<img src="%s" alt="%s" class="%s" width="%d" height="%d">', $src, $a, $c, (int)$size, (int)$size);
}
