<?php

function validateBrandData(array $data, int $id=0): array
{
    $errors=[];
    if ($data['title']==='' || mb_strlen($data['title'])>200) $errors['title']='Введите название до 200 символов.';
    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$data['slug']) || strlen($data['slug'])>200) $errors['slug']='Введите корректный slug.';
    if (in_array(mb_strtolower($data['title']), ['nordshift', 'nord shift', 'nord-shift'], true)) {
        $errors['title'] = 'Укажите название производителя товара.';
    }
    if (in_array($data['slug'], ['nordshift', 'nord-shift'], true)) {
        $errors['slug'] = 'Укажите адрес бренда производителя.';
    }
    foreach (getBrands() as $brand) {
        if ((int)$brand['id'] === $id) {
            if ($brand['slug'] === UNSPECIFIED_BRAND_SLUG && $data['slug'] !== $brand['slug']) {
                $errors['slug'] = 'Адрес служебной записи закреплён за товарами без указанного производителя.';
            }
            if ($brand['slug'] === UNSPECIFIED_BRAND_SLUG && $data['title'] !== $brand['title']) {
                $errors['title'] = 'Название служебной записи закреплено за товарами без указанного производителя.';
            }
            continue;
        }
        if (mb_strtolower($brand['title'])===mb_strtolower($data['title'])) $errors['title']='Бренд с таким названием уже есть.';
        if ($brand['slug']===$data['slug']) $errors['slug']='Этот slug уже используется.';
    }
    return $errors;
}
