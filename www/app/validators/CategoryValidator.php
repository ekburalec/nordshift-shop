<?php

function validateCategoryData(array $data, int $id=0): array
{
    $errors=[];
    $tree=getCategoryTree();
    $byId=array_column($tree,null,'id');
    $current=$byId[$id] ?? null;
    $parent=$byId[$data['parent_id']] ?? null;
    if ($data['title']==='' || mb_strlen($data['title'])>200) $errors['title']='Введите название до 200 символов.';
    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$data['slug']) || strlen($data['slug'])>200) $errors['slug']='Введите корректный slug.';
    if ($data['position']<0 || $data['position']>999999) $errors['position']='Введите позицию от 0 до 999999.';
    if (!$parent || ($current && !$current['parent_id'])) $errors['parent_id']='Выберите допустимую родительскую категорию.';
    if ($current && $parent && $current['root_slug']!==$parent['root_slug']) $errors['parent_id']='Перемещение между разделами запрещено.';
    for ($node=$parent; $node; $node=$byId[$node['parent_id']] ?? null) {
        if ((int)$node['id']===$id) { $errors['parent_id']='Нельзя выбрать себя или потомка.'; break; }
    }
    foreach ($tree as $row) {
        if ((int)$row['id']===$id) continue;
        if ($row['slug']===$data['slug']) $errors['slug']='Этот slug уже используется.';
        if ((int)$row['parent_id']===$data['parent_id'] && mb_strtolower($row['title'])===mb_strtolower($data['title'])) $errors['title']='Название уже используется в этой категории.';
    }
    return $errors;
}
