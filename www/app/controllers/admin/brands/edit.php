<?php
$record=getBrandById($recordId);
requireFound($record);

$feedback=$_SESSION['brands_form_' . ($record['id'] ?? 'new')] ?? [];
unset($_SESSION['brands_form_' . ($record['id'] ?? 'new')]);
renderTemplate('admin/pages/brands/form.tpl',[
    'record'=>$record,'input'=>$feedback['input'] ?? ($record ?? ['title'=>'','slug'=>'']),
    'errors'=>$feedback['errors'] ?? []
]);
