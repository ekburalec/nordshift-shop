<?php

function isValidVideoUrl(string $url): bool
{
    return strlen($url) <= 2048
        && filter_var($url, FILTER_VALIDATE_URL) !== false
        && strtolower((string) parse_url($url, PHP_URL_SCHEME)) === 'https'
        && parse_url($url, PHP_URL_USER) === null;
}

// Адрес плеера формируется только из идентификатора публичного ролика.
function getVideoEmbedUrl(string $url): ?string
{
    $parts = parse_url($url);
    $host = strtolower($parts['host'] ?? '');
    $path = $parts['path'] ?? '';

    if (isset($parts['port']) && $parts['port'] !== 443) {
        return null;
    }
    if (in_array($host, ['rutube.ru', 'www.rutube.ru'], true)
        && preg_match('~^/video/([a-f0-9]{32})/?$~iD', $path, $matches)) {
        return 'https://rutube.ru/play/embed/' . $matches[1];
    }

    $videoId = '';
    if ($host === 'youtu.be') {
        $videoId = substr($path, 1);
    } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
        if ($path === '/watch') {
            parse_str($parts['query'] ?? '', $query);
            $videoId = $query['v'] ?? '';
        } elseif (preg_match('~^/(?:shorts|live)/([^/]+)/?$~D', $path, $matches)) {
            $videoId = $matches[1];
        }
    }

    if (is_string($videoId) && preg_match('/^[a-zA-Z0-9_-]{11}$/D', $videoId)) {
        return 'https://www.youtube-nocookie.com/embed/' . $videoId;
    }

    return null;
}
