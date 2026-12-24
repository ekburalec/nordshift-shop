<?php
$items=getBrands();
renderTemplate('admin/pages/brands/list.tpl',['items'=>$items,'success'=>getFlash('success'),'error'=>getFlash('error')]);
