<?php

function getProductReviewSummary(int $productId): array
{
    $stmt = getDB()->prepare(
        "SELECT COUNT(*) AS review_count, AVG(rating) AS review_average
         FROM product_reviews WHERE product_id = :product_id AND status = 'published'"
    );
    $stmt->execute(['product_id' => $productId]);
    return $stmt->fetch();
}

function getPublishedProductReviews(int $productId, int $limit, int $offset): array
{
    $stmt = getDB()->prepare(
        "SELECT rating, body, created_at FROM product_reviews
         WHERE product_id = :product_id AND status = 'published'
         ORDER BY id DESC LIMIT :limit OFFSET :offset"
    );
    $stmt->bindValue(':product_id', $productId, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getCustomerProductReviewStatus(int $productId, int $customerId): ?string
{
    $stmt = getDB()->prepare('SELECT status FROM product_reviews WHERE product_id = ? AND customer_id = ?');
    $stmt->execute([$productId, $customerId]);
    $status = $stmt->fetchColumn();
    return $status === false ? null : $status;
}

function customerCompletedProductOrder(int $productId, int $customerId): bool
{
    $stmt = getDB()->prepare(
        "SELECT EXISTS (
            SELECT 1 FROM orders JOIN order_items ON order_items.order_id = orders.id
            WHERE orders.customer_user_id = :customer_id AND orders.status = 'completed'
              AND order_items.product_id = :product_id
        )"
    );
    $stmt->execute(['product_id' => $productId, 'customer_id' => $customerId]);
    return (bool)$stmt->fetchColumn();
}

function insertProductReview(int $productId, int $customerId, int $rating, string $body): bool
{
    $stmt = getDB()->prepare(
        "INSERT INTO product_reviews (product_id, customer_id, rating, body)
         SELECT id, :customer_id, :rating, :body FROM products
         WHERE id = :product_id AND status = 'published'
         ON CONFLICT(product_id, customer_id) DO NOTHING"
    );
    $stmt->execute(['product_id' => $productId, 'customer_id' => $customerId, 'rating' => $rating, 'body' => $body]);
    return $stmt->rowCount() === 1;
}

function countReviewsForModeration(string $status): int
{
    $stmt = getDB()->prepare("SELECT COUNT(*) FROM product_reviews WHERE (:status = '' OR status = :status)");
    $stmt->execute(['status' => $status]);
    return (int)$stmt->fetchColumn();
}

function getReviewsForModeration(string $status, int $limit, int $offset): array
{
    $stmt = getDB()->prepare(
        "SELECT reviews.id, reviews.rating, reviews.body, reviews.status, reviews.created_at,
                products.title AS product_title, products.slug, products.status AS product_status
         FROM product_reviews AS reviews JOIN products ON products.id = reviews.product_id
         WHERE (:status = '' OR reviews.status = :status)
         ORDER BY reviews.id DESC LIMIT :limit OFFSET :offset"
    );
    $stmt->bindValue(':status', $status);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function updateProductReviewStatus(int $id, string $expectedStatus, string $status, int $adminId): bool
{
    $stmt = getDB()->prepare(
        "UPDATE product_reviews SET status = :status, moderated_by = :admin_id, moderated_at = datetime('now')
         WHERE id = :id AND status = :expected_status"
    );
    $stmt->execute(['id' => $id, 'expected_status' => $expectedStatus, 'status' => $status, 'admin_id' => $adminId]);
    return $stmt->rowCount() === 1;
}
