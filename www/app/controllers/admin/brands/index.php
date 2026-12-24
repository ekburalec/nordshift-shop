<?php
requireAdmin();
require_once ROOT . 'app/models/brands.php';
require_once ROOT . 'app/validators/BrandValidator.php';
$action=$segments[2] ?? '';
if ($action==='' && isGet()) { require ROOT . 'app/controllers/admin/brands/list.php'; return; }
if ($action==='create' && !isset($segments[3]) && (isGet() || isPost())) {
    require ROOT . 'app/controllers/admin/brands/' . (isPost()?'store.php':'create.php'); return;
}
if (isset($segments[3]) && !isset($segments[4])) {
    $recordId=requireNumericId($action);
    if ($segments[3]==='edit' && (isGet() || isPost())) { require ROOT . 'app/controllers/admin/brands/' . (isPost()?'update.php':'edit.php'); return; }
    if ($segments[3]==='delete' && isPost()) { require ROOT . 'app/controllers/admin/brands/delete.php'; return; }
}
abort404();
