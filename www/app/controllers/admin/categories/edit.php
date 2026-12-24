<?php
$record=getCategoryById($recordId);
requireFound($record);
if ($record['parent_id']===null) abort404();
$feedback=$_SESSION['categories_form_' . ($record['id'] ?? 'new')] ?? [];
unset($_SESSION['categories_form_' . ($record['id'] ?? 'new')]);
$tree = getCategoryTree();
$current = array_column($tree, null, 'id')[$recordId];
$categories = array_values(array_filter($tree, static fn(array $node): bool =>
    $node['root_slug'] === $current['root_slug'] &&
    $node['sort_path'] !== $current['sort_path'] &&
    !str_starts_with($node['sort_path'], $current['sort_path'] . '/')));
renderTemplate('admin/pages/categories/form.tpl',[
    'record'=>$record,'input'=>$feedback['input'] ?? ($record ?? ['title'=>'','slug'=>'','position'=>1,'parent_id'=>0]),
    'errors'=>$feedback['errors'] ?? [],'categories'=>$categories
]);
