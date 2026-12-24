<?php
if (isset($segments[1]) || !isGet()) { abort404(); }
require ROOT . 'app/controllers/catalog/list.php';
