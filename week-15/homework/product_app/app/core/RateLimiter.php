<?php
// Le Thu Phuong | 23070512 | Homework 15 | 2026-12-06
namespace App\Core;
final class RateLimiter
{
    public const MAX_ATTEMPTS = 5;
    public const WINDOW = 900;
    // Lock the IP's file throughout credential checking to avoid concurrent bypass.
    // The callback returns true only for valid credentials.
    public static function attempt(string $ip, callable $verify): array
    {
        $dir = dirname(__DIR__, 2).'/storage/ratelimit';
        $path = $dir.'/'.hash('sha256', $ip).'.json';
        $handle = @fopen($path, 'c+');
        if (!$handle) throw new \RuntimeException('Rate limit storage unavailable.');
        try {
            if (!flock($handle, LOCK_EX)) throw new \RuntimeException('Rate limit lock unavailable.');
            $raw = stream_get_contents($handle);
            $state = $raw === '' ? [] : json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($state)) throw new \RuntimeException('Invalid rate limit state.');
            $now = time();
            $attempts = array_values(array_filter($state['attempts'] ?? [], static fn($t) => is_int($t) && $t > $now-self::WINDOW));
            sort($attempts);
            $blocked = count($attempts) >= self::MAX_ATTEMPTS;
            $success = false;
            if (!$blocked) {
                $success = (bool)$verify();
                if ($success) $attempts = [];
                else $attempts[] = $now;
            }
            $retry = count($attempts) >= self::MAX_ATTEMPTS ? max(1, $attempts[0]+self::WINDOW-$now) : 0;
            $json = json_encode(['attempts'=>$attempts], JSON_THROW_ON_ERROR);
            rewind($handle);
            if (!ftruncate($handle, 0) || fwrite($handle, $json) !== strlen($json) || !fflush($handle)) throw new \RuntimeException('Cannot save rate limit state.');
            return ['success'=>$success, 'retry_after'=>$retry];
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }
}
