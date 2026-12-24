<?php
$record=null;
$feedback=$_SESSION['categories_form_' . ($record['id'] ?? 'new')] ?? [];
unset($_SESSION['categories_form_' . ($record['id'] ?? 'new')]);
renderTemplate('admin/pages/categories/form.tpl',[
    'record'=>$record,'input'=>$feedback['input'] ?? ($record ?? ['title'=>'','slug'=>'','position'=>1,'parent_id'=>0]),
    'errors'=>$feedback['errors'] ?? [],'categories'=>getCategoryTree()
]);
