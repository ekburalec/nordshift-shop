<?php

require_once ROOT . 'app/helpers/video-url.php';
require_once ROOT . 'app/models/products.php';

function prepareHomeVideoReviews(array $selection): array
{
    $reviews = [];

    foreach ($selection as $entry) {
        $title = trim($entry['title'] ?? '');
        $cover = trim($entry['cover'] ?? '');
        if ($title === ''
            || !preg_match('~^assets/img/(?:[a-z0-9_-]+/)*[a-z0-9_-]+\.(?:webp|jpe?g|png)$~iD', $cover)
            || !is_file(ROOT . $cover)) {
            continue;
        }

        if (($entry['preview'] ?? false) === true) {
            $reviews[] = ['title' => $title, 'cover' => $cover, 'url' => null];
            continue;
        }

        $publishedAt = trim($entry['published_at'] ?? '');
        $date = preg_match('/^\d{4}-\d{2}-\d{2}$/D', $publishedAt)
            ? DateTimeImmutable::createFromFormat('!Y-m-d', $publishedAt)
            : false;
        if (!$date || $date->format('Y-m-d') !== $publishedAt) {
            continue;
        }

        $url = trim($entry['url'] ?? '');
        $productSlug = trim($entry['product_slug'] ?? '');
        if ($productSlug !== '') {
            $product = getProductBySlug($productSlug);
            if (!$product || $product['status'] !== 'published') {
                continue;
            }
            $url = trim($product['video_url']);
        }
        if (!isValidVideoUrl($url)) {
            continue;
        }

        $reviews[] = [
            'title' => $title,
            'cover' => $cover,
            'published_at' => $publishedAt,
            'formatted_date' => $date->format('d.m.Y'),
            'url' => $url,
            'embed_url' => getVideoEmbedUrl($url),
        ];
    }

    return $reviews;
}
