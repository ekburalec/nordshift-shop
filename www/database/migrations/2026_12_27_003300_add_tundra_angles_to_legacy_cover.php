<?php
// no-transaction

return static function (PDO $pdo, string $filesRoot = ROOT): void {
    require_once ROOT . 'config/images.php';
    require_once ROOT . 'app/core/error-logger.php';
    require_once ROOT . 'app/services/images.php';

    // Earlier demo catalog installations recorded the original upload as JPEG.
    $slug = 'demo-snowmobile-tundra-600';
    $findProduct = $pdo->prepare('SELECT id FROM products WHERE slug = :slug');
    $findProduct->execute([':slug' => $slug]);
    $productId = $findProduct->fetchColumn();
    $findProduct->closeCursor();
    if ($productId === false) {
        return;
    }

    $findPhotos = $pdo->prepare(
        'SELECT product_images.id, files.original_name
         FROM product_images JOIN files ON files.id = product_images.file_id
         WHERE product_images.product_id = :id'
    );
    $findFile = $pdo->prepare('SELECT variants FROM files WHERE id = :id');
    $attachPhoto = $pdo->prepare(
        'INSERT INTO product_images (product_id, file_id, position) VALUES (:product_id, :file_id, :position)'
    );
    $savedPaths = [];

    $pdo->beginTransaction();
    try {
        $findPhotos->execute([':id' => $productId]);
        $photos = $findPhotos->fetchAll(PDO::FETCH_ASSOC);
        $findPhotos->closeCursor();
        $cover = $photos[0] ?? null;
        if (count($photos) !== 1 || $cover['original_name'] !== $slug . '-illustration.jpg') {
            $pdo->commit();
            return;
        }

        foreach (['front', 'side', 'rear'] as $index => $angle) {
            $name = $slug . '-' . $angle . '.webp';
            $source = ROOT . 'database/seeds/product-covers/' . $name;
            $info = is_file($source) ? getimagesize($source) : false;
            if ($info === false || $info['mime'] !== 'image/webp' || $info[0] !== 1440 || $info[1] !== 1080
                || filesize($source) > IMAGE_MAX_UPLOAD_BYTES) {
                throw new RuntimeException('Некорректный исходник ракурса Tundra 600: ' . $name);
            }

            $fileId = storeUploadedImage(['name' => $name, 'tmp_name' => $source], 'product_photo', 0, $pdo, $filesRoot);
            if ($fileId === 0) {
                throw new RuntimeException('Не удалось сохранить ракурс Tundra 600: ' . $name);
            }

            $findFile->execute([':id' => $fileId]);
            $variants = decodeImageVariants((string)$findFile->fetchColumn());
            $findFile->closeCursor();
            foreach ($variants as $variant) {
                array_push($savedPaths, ...array_values($variant['files']));
            }
            $attachPhoto->execute([
                ':product_id' => $productId,
                ':file_id' => $fileId,
                ':position' => $index + 1,
            ]);
        }

        $moveCover = $pdo->prepare('UPDATE product_images SET position = 4 WHERE id = :id');
        $moveCover->execute([':id' => $cover['id']]);
        $pdo->commit();
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        removeImageFiles($savedPaths, $filesRoot);
        throw $exception;
    }
};
