<?php

require_once ROOT . 'app/models/cart_offers.php';
require_once ROOT . 'app/models/products.php';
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
    $stock = $offer['variant_stock'] ?? $offer['stock'];
    $offer['stock'] = $stock === null ? null : (int)$stock;
    $offer['variant'] = $variantId === 0 ? '' : productVariantLabel($offer);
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
    if ($offer === null || $offer['stock'] === 0) {
        return 'Этот товар или вариант сейчас недоступен.';
    }
    $quantity = ($line['quantity'] ?? 0) + 1;
    if ($offer['stock'] !== null && $quantity > $offer['stock']) {
        return 'Доступно ' . $offer['stock'] . ' шт.';
    }
    if ($quantity > CART_QUANTITY_LIMIT || ($line === null && count($_SESSION['cart'] ?? []) >= CART_LINE_LIMIT)) {
        return 'Достигнут лимит корзины.';
    }
    $_SESSION['cart'][$key] = [
        'product_id' => $productId, 'variant_id' => $variantId, 'quantity' => $quantity,
        'title' => $offer['title'], 'variant' => $offer['variant'], 'price' => $line['price'] ?? $offer['price'],
    ];
    return null;
}

function getCartView(bool $forCheckout = false): array
{
    $items = [];
    $total = 0;
    $hasUnavailable = false;
    $photos = [];
    foreach ($_SESSION['cart'] ?? [] as $line) {
        $productId = $line['product_id'];
        $offer = currentCartOffer($productId, $line['variant_id']);
        $stock = $offer['stock'] ?? null;
        if ($forCheckout && $offer !== null) {
            $availability = getProductStockAvailability($productId, $line['variant_id'] ?: null);
            $stock = $availability === false ? 0 : $availability['available_stock'];
        }
        $quantity = $line['quantity'];
        $price = $offer['price'] ?? null;
        $error = match (true) {
            $offer === null => 'Товар или выбранный вариант больше недоступен.',
            $stock === 0 => $forCheckout ? 'Доступно 0 шт.' : 'Товар закончился.',
            $stock !== null && $quantity > $stock => 'Доступно ' . $stock . ' шт. Уменьшите количество.',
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
            'photo' => $photos[$productId] ?? null, 'price' => $price, 'subtotal' => $subtotal, 'error' => $error,
            'stock' => $stock,
            'price_changed' => $price !== null && $price !== $line['price'],
            'can_increase' => $error === '' && $quantity < min($stock ?? CART_QUANTITY_LIMIT, CART_QUANTITY_LIMIT),
        ]);
    }
    return ['items' => $items, 'total' => $total, 'has_unavailable' => $hasUnavailable];
}
