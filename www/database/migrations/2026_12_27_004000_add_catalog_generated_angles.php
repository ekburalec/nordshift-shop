<?php
// no-transaction

return static function (PDO $pdo, string $filesRoot = ROOT): void {
    require_once ROOT . 'config/images.php';
    require_once ROOT . 'app/core/error-logger.php';
    require_once ROOT . 'app/services/images.php';

    $slugs = [
        'belt', 'boots', 'box', 'demo-boots-polar', 'demo-drive-belt-tundra', 'demo-helmet-frost',
        'demo-snowmobile-diesel', 'demo-snowmobile-electric', 'demo-snowmobile-hybrid',
        'demo-snowmobile-ridge-800', 'demo-suit-membrane', 'demo-tunnel-bag-25', 'demo-variator-belt-36',
        'gloves', 'helmet', 'oil', 'polaris', 'polaris-650-switchback', 'skids', 'suit', 'summit', 'viking', 'yamaha',
    ];
    $findProduct = $pdo->prepare(
        'SELECT products.id, product_images.position, files.original_name
         FROM products
         JOIN product_images ON product_images.product_id = products.id
         JOIN files ON files.id = product_images.file_id
         WHERE products.slug = :slug'
    );
    $findFile = $pdo->prepare('SELECT variants FROM files WHERE id = :id');
    $attachPhoto = $pdo->prepare(
        'INSERT INTO product_images (product_id, file_id, position)
         VALUES (:product_id, :file_id, :position)'
    );
    $savedPaths = [];

    $pdo->beginTransaction();
    try {
        foreach ($slugs as $slug) {
            $findProduct->execute([':slug' => $slug]);
            $photos = $findProduct->fetchAll(PDO::FETCH_ASSOC);
            $findProduct->closeCursor();
            $cover = $slug === 'polaris-650-switchback'
                ? $slug . '-sp-146-2024-polaris'
                : $slug . '-illustration';
            if (count($photos) !== 1
                || !in_array($photos[0]['original_name'], [$cover . '.jpg', $cover . '.webp'], true)) {
                continue;
            }

            foreach ([2, 3, 4] as $slot) {
                $name = $slug . '-generated-angle-' . $slot . '.webp';
                $source = ROOT . 'database/seeds/product-angles/' . $name;
                $info = is_file($source) ? getimagesize($source) : false;
                if ($info === false || $info['mime'] !== 'image/webp' || $info[0] !== 1440 || $info[1] !== 1080
                    || filesize($source) > IMAGE_MAX_UPLOAD_BYTES) {
                    throw new RuntimeException('Некорректный исходник ракурса: ' . $name);
                }

                $fileId = storeUploadedImage(['name' => $name, 'tmp_name' => $source], 'product_photo', 0, $pdo, $filesRoot);
                if ($fileId === 0) {
                    throw new RuntimeException('Не удалось сохранить ракурс: ' . $name);
                }

                $findFile->execute([':id' => $fileId]);
                $variants = decodeImageVariants((string)$findFile->fetchColumn());
                $findFile->closeCursor();
                foreach ($variants as $variant) {
                    array_push($savedPaths, ...array_values($variant['files']));
                }
                $attachPhoto->execute([
                    ':product_id' => $photos[0]['id'],
                    ':file_id' => $fileId,
                    ':position' => (int)$photos[0]['position'] + $slot - 1,
                ]);
            }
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
