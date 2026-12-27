<?php

require_once ROOT . 'app/helpers/catalog-collections.php';
require_once ROOT . 'app/validators/ProductVariantValidator.php';
require_once ROOT . 'app/models/product_variants.php';
require_once ROOT . 'app/helpers/product-purchase.php';
require_once ROOT . 'app/validators/UsedSnowmobileReportValidator.php';

function productFormInput(): array
{
    $input = [];
    foreach (['title', 'slug', 'price', 'stock', 'status', 'description', 'video_url'] as $key) {
        $value = $_POST[$key] ?? '';
        $input[$key] = is_string($value) ? trim($value) : '';
    }
    $input['description'] = str_replace(["\r\n", "\r"], "\n", $input['description']);
    $removed = is_array($_POST['remove_photos'] ?? null) ? $_POST['remove_photos'] : [];
    $input['remove_photos'] = array_values(array_filter($removed,
        static fn($id): bool => is_string($id) && ctype_digit($id)));
    foreach (['category_id', 'brand_id'] as $key) {
        $value = $_POST[$key] ?? '';
        $input[$key] = is_string($value) && ctype_digit($value) ? (int)$value : 0;
    }
    $category = getCategoryRoot($input['category_id']);
    $input['size_chart'] = ($category['slug'] ?? '') === 'equipment' && is_string($_POST['size_chart'] ?? null)
        ? postText('size_chart') : '';
    $input['variants'] = productVariantInput($_POST['variants'] ?? []);
    $input['preorder_enabled'] = (int)(($_POST['preorder_enabled'] ?? null) === '1');
    $input['collections'] = [];
    if (($category['slug'] ?? '') === 'snowmobiles' && is_array($_POST['collections'] ?? null)) {
        $input['collections'] = array_values(array_filter(array_keys(getManualSnowmobileCollections()),
            static fn(string $slug): bool => in_array($slug, $_POST['collections'], true)));
    }
    $fields = productSpecificationFields()[$category['slug'] ?? ''] ?? [];
    $input['specifications'] = [];
    $submitted = $_POST['specifications'][$category['slug'] ?? ''] ?? [];
    foreach ($fields as $field) {
        $value = $submitted[$field] ?? '';
        if (!is_string($value) || trim($value) !== '') {
            $input['specifications'][$field] = is_string($value) ? trim($value) : null;
        }
    }
    $input['used_report'] = null;
    $input['remove_defect_photos'] = [];
    if (isUsedSnowmobile($category['slug'] ?? '', $input['specifications'])
        && ($_POST['used_report_present'] ?? null) === '1') {
        $input['used_report'] = usedSnowmobileReportInput();
        $removed = is_array($_POST['remove_defect_photos'] ?? null) ? $_POST['remove_defect_photos'] : [];
        $input['remove_defect_photos'] = array_values(array_filter($removed,
            static fn($id): bool => is_string($id) && ctype_digit($id)));
    }
    return $input;
}

function productDataForSave(array $input, int $excludeId = 0): array
{
    if ($input['slug'] === '') {
        $map = array_combine(preg_split('//u', 'абвгдеёжзийклмнопрстуфхцчшщъыьэюя', -1, PREG_SPLIT_NO_EMPTY),
            ['a','b','v','g','d','e','yo','zh','z','i','j','k','l','m','n','o','p','r','s','t','u','f','kh','ts','ch','sh','sch','','y','','e','yu','ya']);
        $base = trim(substr(preg_replace('/[^a-z0-9]+/', '-', strtr(mb_strtolower($input['title']), $map)), 0, 180), '-') ?: 'product';
        $input['slug'] = $base;
        $suffix = 2;
        while (($existing = getProductBySlug($input['slug'])) && (int)$existing['id'] !== $excludeId) {
            $input['slug'] = $base . '-' . $suffix++;
        }
    }
    $input['price'] = (int)$input['price'];
    $input['stock'] = $input['stock'] === '' ? null : (int)$input['stock'];
    if (isset($input['specifications'][PART_COMPATIBILITY_FIELD])) {
        $vehicles = parsePartCompatibility($input['specifications'][PART_COMPATIBILITY_FIELD]);
        $input['specifications'][PART_COMPATIBILITY_FIELD] = implode("\n", array_map(
            static fn(array $vehicle): string => implode(' | ', $vehicle),
            $vehicles
        ));
    }
    $input['specifications'] = json_encode((object)$input['specifications'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    $input['collections'] = json_encode($input['collections'] ?? [], JSON_THROW_ON_ERROR);
    unset($input['remove_photos']);
    return $input;
}

function productFormErrors(array $input, int $id = 0): array
{
    $errors = validateProductData($input, getCategoryTree(), getBrands()) + validateProductPurchaseData($input);
    if ($input['used_report'] !== null) {
        $errors += validateUsedSnowmobileReport($input['used_report']);
    }
    if ($input['slug'] !== '' && ($existing = getProductBySlug($input['slug'])) && (int)$existing['id'] !== $id) {
        $errors['slug'] = 'Этот адрес уже используется.';
    }
    return $errors;
}

function renderProductForm(?array $product): void
{
    $inventory = null;
    $variantInventory = [];
    $input = $product === null ? [
        'title' => '', 'slug' => '', 'price' => '', 'description' => '', 'status' => 'draft',
        'category_id' => 0, 'brand_id' => 0, 'specifications' => [], 'collections' => [],
        'variants' => [], 'stock' => '', 'size_chart' => '', 'video_url' => '', 'preorder_enabled' => 0,
    ] : $product;
    if ($product !== null) {
        $input['specifications'] = json_decode($product['specifications'], true) ?: [];
        $input['collections'] = json_decode($product['collections'], true) ?: [];
        $input['variants'] = getProductVariants((int)$product['id']);
        $inventory = getProductStockAvailability((int)$product['id']);
        foreach ($input['variants'] as $variant) {
            $variantInventory[productVariantKey($variant)] = $variant;
        }
    }
    $key = 'product_form_' . ($product['id'] ?? 'new');
    $feedback = $_SESSION[$key] ?? [];
    unset($_SESSION[$key]);
    $input = $feedback['input'] ?? $input;
    $categories = getCategoryTree();
    $activeCategory = array_column($categories, null, 'id')[$input['category_id']] ?? null;
    $activeSection = $activeCategory['root_slug'] ?? '';
    renderTemplate('admin/pages/products/form.tpl', [
        'product' => $product, 'input' => $input, 'activeSection' => $activeSection,
        'inventory' => $inventory, 'variantInventory' => $variantInventory,
        'errors' => $feedback['errors'] ?? [], 'categories' => $categories, 'brands' => getBrands(),
        'specificationFields' => productSpecificationFields(),
        'specificationOptions' => productSpecificationOptions(),
        'numericEquipmentFields' => equipmentNumericSpecifications(),
        'collections' => getManualSnowmobileCollections(),
        'photos' => $product ? getProductPhotoVariants((int)$product['id'], 'card') : [],
        'showUsedReport' => isUsedSnowmobile($activeSection, $input['specifications']),
        'usedReport' => $input['used_report'] ?? ($product ? getUsedSnowmobileReport((int)$product['id']) : []),
        'defectPhotos' => $product ? getDefectPhotoVariants((int)$product['id'], 'card') : [],
    ]);
}

function redirectProductForm(array $input, array $errors, int $id = 0): never
{
    $key = 'product_form_' . ($id ?: 'new');
    $_SESSION[$key] = ['input' => $input, 'errors' => $errors];
    redirectTo($id ? 'admin/products/' . $id . '/edit' : 'admin/products/create');
}
