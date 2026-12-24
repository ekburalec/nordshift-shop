<?php
if (!verifyCsrfToken($_POST['_csrf'] ?? null)) abort404();

$input=['title'=>is_string($_POST['title'] ?? null)?trim($_POST['title']):'', 'slug'=>is_string($_POST['slug'] ?? null)?trim($_POST['slug']):''];
$errors=validateBrandData($input);
if (!$errors) {
    try { createBrand($input); setFlash('success','Изменения сохранены.'); redirectTo('admin/brands'); }
    catch (PDOException $exception) { $errors['save']='Не удалось сохранить запись. Проверьте уникальность и связи.'; }
}
$_SESSION['brands_form_' . 'new']=['input'=>$input,'errors'=>$errors];
redirectTo('admin/brands/create');
