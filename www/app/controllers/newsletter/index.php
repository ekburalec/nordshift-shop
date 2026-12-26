<?php

if (isset($segments[2])) {
    abort404();
}

switch ($segments[1] ?? '') {
    case 'subscribe':
        require ROOT . 'app/controllers/newsletter/subscribe.php';
        break;
    case 'unsubscribe':
        require ROOT . 'app/controllers/newsletter/' . (isPost() ? 'unsubscribe.php' : 'unsubscribe-form.php');
        break;
    default:
        abort404();
}
