<?php
$items=getCategoryTree();
renderTemplate('admin/pages/categories/list.tpl',['items'=>$items,'success'=>getFlash('success'),'error'=>getFlash('error')]);
