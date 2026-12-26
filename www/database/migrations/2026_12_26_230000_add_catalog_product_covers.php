<?php
// no-transaction

return static function (PDO $pdo, string $filesRoot = ROOT): void {
    require_once ROOT . 'config/images.php';
    require_once ROOT . 'app/core/error-logger.php';
    require_once ROOT . 'app/services/images.php';

    $slugs = [
        'belt', 'boots', 'box', 'demo-boots-polar', 'demo-drive-belt-tundra', 'demo-helmet-frost',
        'demo-snowmobile-diesel', 'demo-snowmobile-electric', 'demo-snowmobile-hybrid',
        'demo-snowmobile-ridge-800', 'demo-snowmobile-tundra-600', 'demo-suit-membrane',
        'demo-tunnel-bag-25', 'demo-variator-belt-36', 'gloves', 'helmet', 'oil', 'polaris',
        'polaris-650-switchback', 'skids', 'suit', 'summit', 'viking', 'yamaha',
    ];
    $findProduct = $pdo->prepare(
        'SELECT id, (SELECT COALESCE(MAX(position), 0) + 1 FROM product_images WHERE product_id = products.id) AS position
         FROM products WHERE slug = :slug AND NOT EXISTS (
            SELECT 1 FROM product_images WHERE product_id = products.id AND file_id IS NOT NULL
         )'
    );
    $findFile = $pdo->prepare('SELECT variants FROM files WHERE id = :id');
    $attachFile = $pdo->prepare(
        'INSERT INTO product_images (product_id, file_id, position) VALUES (:product_id, :file_id, :position)'
    );
    $savedPaths = [];

    // Файлы должны оставаться пригодными для повторного запуска, даже если раннер не запишет отметку миграции.
    $pdo->beginTransaction();
    try {
        foreach ($slugs as $slug) {
            $findProduct->execute([':slug' => $slug]);
            $product = $findProduct->fetch(PDO::FETCH_ASSOC);
            $findProduct->closeCursor();
            if ($product === false) {
                continue;
            }

            $source = ROOT . 'database/seeds/product-covers/' . $slug . '.webp';
            $info = is_file($source) ? getimagesize($source) : false;
            if ($info === false || $info['mime'] !== 'image/webp' || $info[0] !== 1440 || $info[1] !== 1080
                || filesize($source) > IMAGE_MAX_UPLOAD_BYTES) {
                throw new RuntimeException('Некорректный исходник обложки: ' . $slug);
            }

            $name = $slug === 'polaris-650-switchback'
                ? 'polaris-650-switchback-sp-146-2024-polaris.webp'
                : $slug . '-illustration.webp';
            $fileId = storeUploadedImage(['name' => $name, 'tmp_name' => $source], 'product_photo', 0, $pdo, $filesRoot);
            if ($fileId === 0) {
                throw new RuntimeException('Не удалось сохранить обложку: ' . $slug);
            }

            $findFile->execute([':id' => $fileId]);
            $variants = decodeImageVariants((string)$findFile->fetchColumn());
            $findFile->closeCursor();
            foreach ($variants as $variant) {
                array_push($savedPaths, ...array_values($variant['files']));
            }
            $attachFile->execute([
                ':product_id' => $product['id'], ':file_id' => $fileId, ':position' => $product['position'],
            ]);
        }
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        removeImageFiles($savedPaths, $filesRoot);
        throw $exception;
    }
};
