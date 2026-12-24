<?php
requireAdmin();
require_once ROOT . 'app/models/categories.php';
require_once ROOT . 'app/validators/CategoryValidator.php';
$action=$segments[2] ?? '';
if ($action==='' && isGet()) { require ROOT . 'app/controllers/admin/categories/list.php'; return; }
if ($action==='create' && !isset($segments[3]) && (isGet() || isPost())) {
    require ROOT . 'app/controllers/admin/categories/' . (isPost()?'store.php':'create.php'); return;
}
if (isset($segments[3]) && !isset($segments[4])) {
    $recordId=requireNumericId($action);
    if ($segments[3]==='edit' && (isGet() || isPost())) { require ROOT . 'app/controllers/admin/categories/' . (isPost()?'update.php':'edit.php'); return; }
    if ($segments[3]==='delete' && isPost()) { require ROOT . 'app/controllers/admin/categories/delete.php'; return; }
}
abort404();
