<?php

require_once ROOT . 'app/models/cart_offers.php';
require_once ROOT . 'app/helpers/product-purchase.php';
require_once ROOT . 'app/services/product-images.php';

const CART_LINE_LIMIT = 100;
const CART_QUANTITY_LIMIT = 999;

function currentCartOffer(int $productId, int $variantId): ?array
{
    $offer = getCartOffer($productId, $variantId);
    if (!$offer || ($variantId === 0 ? $offer['has_variants'] : $offer['variant_id'] === null)) {
        return null;
    }
    $offer['price'] = (int)($offer['variant_price'] ?? $offer['price']);
    $offer['variant'] = $variantId === 0 ? '' : productVariantLabel($offer);
    $offer['is_preorder'] = productCanPreorder($offer['available_stock'], (bool)$offer['preorder_enabled']);
    return $offer;
}

function changeCart(int $productId, int $variantId, string $operation): ?string
{
    $key = $productId . ':' . $variantId;
    $line = $_SESSION['cart'][$key] ?? null;
    if ($operation === 'remove') {
        unset($_SESSION['cart'][$key]);
        return null;
    }
    if ($operation === 'decrease' && ($line['quantity'] ?? 0) > 1) {
        $_SESSION['cart'][$key]['quantity']--;
        return null;
    }
    if ($operation !== 'add' && ($line === null || $operation === 'decrease')) {
        return 'Обновите корзину и повторите действие.';
    }
    $offer = currentCartOffer($productId, $variantId);
    if ($offer === null) {
        return 'Этот товар или вариант сейчас недоступен.';
    }
    if ($line !== null && (bool)($line['is_preorder'] ?? false) !== $offer['is_preorder']) {
        return 'Условия покупки изменились. Удалите позицию и добавьте её заново.';
    }
    $quantity = ($line['quantity'] ?? 0) + 1;
    if (!$offer['is_preorder'] && $offer['available_stock'] !== null && $quantity > $offer['available_stock']) {
        return 'Доступно ' . $offer['available_stock'] . ' шт.';
    }
    if ($quantity > CART_QUANTITY_LIMIT || ($line === null && count($_SESSION['cart'] ?? []) >= CART_LINE_LIMIT)) {
        return 'Достигнут лимит корзины.';
    }
    $_SESSION['cart'][$key] = [
        'product_id' => $productId, 'variant_id' => $variantId, 'quantity' => $quantity,
        'is_preorder' => $offer['is_preorder'],
        'title' => $offer['title'], 'variant' => $offer['variant'], 'price' => $line['price'] ?? $offer['price'],
    ];
    return null;
}

function getCartView(): array
{
    $items = [];
    $total = 0;
    $hasUnavailable = false;
    $hasPreorder = false;
    $photos = [];
    foreach ($_SESSION['cart'] ?? [] as $line) {
        $productId = $line['product_id'];
        $offer = currentCartOffer($productId, $line['variant_id']);
        $stock = $offer['available_stock'] ?? null;
        $preorder = (bool)($line['is_preorder'] ?? false);
        $hasPreorder = $hasPreorder || $preorder;
        $quantity = $line['quantity'];
        $price = $offer['price'] ?? null;
        $error = match (true) {
            $offer === null => 'Товар или выбранный вариант больше недоступен.',
            $preorder !== $offer['is_preorder'] => 'Условия покупки изменились. Удалите позицию и добавьте её заново.',
            !$preorder && $stock !== null && $quantity > $stock => 'Доступно ' . $stock . ' шт. Уменьшите количество.',
            $price !== null && $price > intdiv(PHP_INT_MAX - $total, $quantity) => 'Уменьшите количество для расчёта суммы.',
            default => '',
        };
        $subtotal = $error === '' ? $price * $quantity : null;
        $total += $subtotal ?? 0;
        $hasUnavailable = $hasUnavailable || $error !== '';
        if ($offer !== null && !array_key_exists($productId, $photos)) {
            $photos[$productId] = getProductPhotoVariants($productId, 'card')[0]['image'] ?? null;
        }
        $items[] = array_replace($line, [
            'title' => $offer['title'] ?? $line['title'], 'variant' => $offer['variant'] ?? $line['variant'],
            'slug' => $offer['slug'] ?? null,
            'category_id' => $offer['category_id'] ?? null,
            'photo' => $photos[$productId] ?? null, 'price' => $price, 'subtotal' => $subtotal, 'error' => $error,
            'stock' => $stock, 'is_preorder' => $preorder,
            'price_changed' => $price !== null && $price !== $line['price'],
            'can_increase' => $error === '' && $quantity < min($preorder ? CART_QUANTITY_LIMIT : ($stock ?? CART_QUANTITY_LIMIT), CART_QUANTITY_LIMIT),
        ]);
    }
    return ['items' => $items, 'total' => $total, 'has_unavailable' => $hasUnavailable, 'has_preorder' => $hasPreorder];
}
