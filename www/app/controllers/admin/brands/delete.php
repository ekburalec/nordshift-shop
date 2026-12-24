<?php
if (!verifyCsrfToken($_POST['_csrf'] ?? null)) abort404();
requireFound(getBrandById($recordId));
try { deleteBrand($recordId); setFlash('success','Запись удалена.'); }
catch(PDOException $exception) { setFlash('error','Удаление невозможно: запись защищена или используется.'); }
redirectTo('admin/brands');
