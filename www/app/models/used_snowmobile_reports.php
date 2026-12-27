<?php

function getUsedSnowmobileReport(int $productId): array
{
    $stmt = getDB()->prepare('SELECT * FROM used_snowmobile_reports WHERE product_id = :id');
    $stmt->execute([':id' => $productId]);
    $report = $stmt->fetch();
    if (!$report) {
        return [];
    }
    $report['inspection_results'] = json_decode($report['inspection_results'], true) ?: [];
    return $report;
}

function saveUsedSnowmobileReport(int $productId, array $report): void
{
    $stmt = getDB()->prepare(
        'INSERT INTO used_snowmobile_reports (product_id, condition_description, defects_status, defects,
             documents, inspection_status, inspection_date, inspection_results, inspection_notes)
         VALUES (:product_id, :condition_description, :defects_status, :defects,
             :documents, :inspection_status, :inspection_date, :inspection_results, :inspection_notes)
         ON CONFLICT(product_id) DO UPDATE SET
             condition_description = excluded.condition_description, defects_status = excluded.defects_status,
             defects = excluded.defects, documents = excluded.documents, inspection_status = excluded.inspection_status,
             inspection_date = excluded.inspection_date, inspection_results = excluded.inspection_results,
             inspection_notes = excluded.inspection_notes'
    );
    $report['inspection_results'] = json_encode((object)$report['inspection_results'], JSON_THROW_ON_ERROR);
    $stmt->execute(['product_id' => $productId] + $report);
}

function getUsedSnowmobileDefectImages(int $productId): array
{
    $stmt = getDB()->prepare(
        'SELECT images.id, files.variants
         FROM used_snowmobile_defect_images AS images JOIN files ON files.id = images.file_id
         WHERE images.product_id = :id ORDER BY images.id'
    );
    $stmt->execute([':id' => $productId]);
    return $stmt->fetchAll();
}

function addUsedSnowmobileDefectImage(int $productId, int $fileId): void
{
    $stmt = getDB()->prepare('INSERT INTO used_snowmobile_defect_images (product_id, file_id) VALUES (:product_id, :file_id)');
    $stmt->execute([':product_id' => $productId, ':file_id' => $fileId]);
}

function removeUsedSnowmobileDefectImage(int $productId, int $imageId): void
{
    $stmt = getDB()->prepare('DELETE FROM used_snowmobile_defect_images WHERE product_id = :product_id AND id = :id');
    $stmt->execute([':product_id' => $productId, ':id' => $imageId]);
}
