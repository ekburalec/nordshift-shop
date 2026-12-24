<?php
if (!verifyCsrfToken($_POST['_csrf'] ?? null)) abort404();
$record=getBrandById($recordId);
requireFound($record);

$input=['title'=>is_string($_POST['title'] ?? null)?trim($_POST['title']):'', 'slug'=>$record['slug']];
$errors=validateBrandData($input, $recordId);
if (!$errors) {
    try { updateBrand($recordId,$input); setFlash('success','Изменения сохранены.'); redirectTo('admin/brands'); }
    catch (PDOException $exception) { $errors['save']='Не удалось сохранить запись. Проверьте уникальность и связи.'; }
}
$_SESSION['brands_form_' . $recordId]=['input'=>$input,'errors'=>$errors];
redirectTo('admin/brands/' . $recordId . '/edit');
