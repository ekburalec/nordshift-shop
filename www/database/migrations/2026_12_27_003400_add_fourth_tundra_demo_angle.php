<?php
// no-transaction

return static function (PDO $pdo, string $filesRoot = ROOT): void {
    require_once ROOT . 'config/images.php';
    require_once ROOT . 'app/core/error-logger.php';
    require_once ROOT . 'app/services/images.php';

    $slug = 'demo-snowmobile-tundra-600';
    $seedNames = [$slug . '-front.webp', $slug . '-side.webp', $slug . '-rear.webp'];
    $originalCovers = [$slug . '-illustration.webp', $slug . '-illustration.jpg'];
    $findPhotos = $pdo->prepare(
        'SELECT products.id AS product_id, product_images.id, files.original_name
         FROM products
         JOIN product_images ON product_images.product_id = products.id
         JOIN files ON files.id = product_images.file_id
         WHERE products.slug = :slug
         ORDER BY product_images.position, product_images.id'
    );
    $savedPaths = [];

    $pdo->beginTransaction();
    try {
        $findPhotos->execute([':slug' => $slug]);
        $photos = $findPhotos->fetchAll(PDO::FETCH_ASSOC);
        $findPhotos->closeCursor();
        $names = array_column($photos, 'original_name');
        $cover = $photos[3] ?? null;
        if (array_slice($names, 0, 3) !== $seedNames
            || count($photos) > 4
            || ($cover !== null && !in_array($cover['original_name'], $originalCovers, true))) {
            $pdo->commit();
            return;
        }

        $name = $slug . '-front-left.webp';
        $source = ROOT . 'database/seeds/product-covers/' . $name;
        $info = is_file($source) ? getimagesize($source) : false;
        if ($info === false || $info['mime'] !== 'image/webp' || $info[0] !== 1440 || $info[1] !== 1080
            || filesize($source) > IMAGE_MAX_UPLOAD_BYTES) {
            throw new RuntimeException('Некорректный исходник четвёртого ракурса Tundra 600');
        }

        $fileId = storeUploadedImage(['name' => $name, 'tmp_name' => $source], 'product_photo', 0, $pdo, $filesRoot);
        if ($fileId === 0) {
            throw new RuntimeException('Не удалось сохранить четвёртый ракурс Tundra 600');
        }
        $findFile = $pdo->prepare('SELECT variants FROM files WHERE id = :id');
        $findFile->execute([':id' => $fileId]);
        $variants = decodeImageVariants((string)$findFile->fetchColumn());
        $findFile->closeCursor();
        foreach ($variants as $variant) {
            array_push($savedPaths, ...array_values($variant['files']));
        }

        if ($cover !== null) {
            $replace = $pdo->prepare('UPDATE product_images SET file_id = :file_id WHERE id = :id');
            $replace->execute([':file_id' => $fileId, ':id' => $cover['id']]);
        } else {
            $attach = $pdo->prepare(
                'INSERT INTO product_images (product_id, file_id, position) VALUES (:product_id, :file_id, 4)'
            );
            $attach->execute([':product_id' => $photos[0]['product_id'], ':file_id' => $fileId]);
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
