<?php

function validateBrandData(array $data, int $id=0): array
{
    $errors=[];
    if ($data['title']==='' || mb_strlen($data['title'])>200) $errors['title']='Введите название до 200 символов.';
    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$data['slug']) || strlen($data['slug'])>200) $errors['slug']='Введите корректный slug.';
    foreach (getBrands() as $brand) {
        if ((int)$brand['id']===$id) continue;
        if (mb_strtolower($brand['title'])===mb_strtolower($data['title'])) $errors['title']='Бренд с таким названием уже есть.';
        if ($brand['slug']===$data['slug']) $errors['slug']='Этот slug уже используется.';
    }
    return $errors;
}
