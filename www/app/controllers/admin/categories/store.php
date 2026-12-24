<?php
if (!verifyCsrfToken($_POST['_csrf'] ?? null)) abort404();

$input=['title'=>is_string($_POST['title'] ?? null)?trim($_POST['title']):'', 'slug'=>is_string($_POST['slug'] ?? null)?trim($_POST['slug']):'', 'position'=>filter_var($_POST['position'] ?? null,FILTER_VALIDATE_INT)!==false?(int)$_POST['position']:-1, 'parent_id'=>is_scalar($_POST['parent_id'] ?? null)?(int)$_POST['parent_id']:0];
$errors=validateCategoryData($input);
if (!$errors) {
    try { createCategory($input); setFlash('success','Изменения сохранены.'); redirectTo('admin/categories'); }
    catch (PDOException $exception) { $errors['save']='Не удалось сохранить запись. Проверьте уникальность и связи.'; }
}
$_SESSION['categories_form_' . 'new']=['input'=>$input,'errors'=>$errors];
redirectTo('admin/categories/create');
