<?php

/*
Проверка пароля при входе и блокировка перебора.

После LOGIN_MAX_ATTEMPTS неудачных попыток за LOGIN_LOCK_MINUTES
пара email + IP блокируется, пока старые попытки не выйдут из окна.
*/

require_once ROOT . 'app/models/users.php';
require_once ROOT . 'app/models/login_attempts.php';

const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_LOCK_MINUTES = 15;
// Хеш случайной строки, созданный с параметрами PASSWORD_DEFAULT в PHP 8.3.
const LOGIN_DUMMY_HASH = '$2y$10$pU6jfpxR5D6UpqUrPuowiuDY5f6iyyXvurTWLnlXc8OVyL.1a1W2a';

function isLoginLocked(string $email, string $ip): bool
{
    return countRecentLoginAttempts($email, $ip, LOGIN_LOCK_MINUTES) >= LOGIN_MAX_ATTEMPTS;
}

/*
Возвращает пользователя при верной паре email/пароль, иначе false.
Неудача записывается в login_attempts, успех очищает счётчик.
*/
function attemptLogin(string $email, string $password, string $ip, string $role): array|false
{
    $user = getUserByEmail($email);

    // Хеш проверяется и для несуществующего email — иначе по времени
    // ответа можно было бы понять, какие адреса есть в базе.
    $matchesRole = $user !== false && $user['role'] === $role;
    $hash = $matchesRole ? (string)$user['password_hash'] : LOGIN_DUMMY_HASH;
    $isValid = password_verify($password, $hash) && $matchesRole;

    if (!$isValid) {
        deleteOldLoginAttempts(1);
        addLoginAttempt($email, $ip);

        return false;
    }

    clearLoginAttempts($email, $ip);

    return $user;
}
