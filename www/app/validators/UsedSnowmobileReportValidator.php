<?php

require_once ROOT . 'app/helpers/used-snowmobile-report.php';

function validateUsedSnowmobileReport(array $report): array
{
    $errors = [];
    foreach (USED_SNOWMOBILE_REPORT_OPTIONS as $field => $options) {
        if (!isset($options[$report[$field]])) {
            $errors['report_' . $field] = 'Выберите один из вариантов в отчёте о состоянии.';
        }
    }
    foreach (['condition_description' => 'Описание состояния', 'defects' => 'Описание дефектов',
        'inspection_notes' => 'Замечания по проверке'] as $field => $label) {
        if (!mb_check_encoding($report[$field]) || mb_strlen($report[$field]) > USED_SNOWMOBILE_TEXT_LIMIT) {
            $errors['report_' . $field] = 'Проверьте поле «' . $label . '». Максимум ' . USED_SNOWMOBILE_TEXT_LIMIT . ' символов.';
        }
    }
    if ($report['defects_status'] === 'found' && $report['defects'] === '') {
        $errors['report_defects'] = 'Опишите обнаруженные дефекты.';
    }
    if ($report['defects_status'] !== 'found' && $report['defects'] !== '') {
        $errors['report_defects'] = 'Выберите «Обнаружены дефекты» или очистите описание дефектов.';
    }
    $date = $report['inspection_date'];
    $results = $report['inspection_results'];
    if ($report['inspection_status'] === 'performed') {
        if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $date)
            || !checkdate((int)substr($date, 5, 2), (int)substr($date, 8, 2), (int)substr($date, 0, 4))
            || $date > date('Y-m-d')) {
            $errors['report_inspection_date'] = 'Укажите дату проведённой проверки не позднее сегодняшней.';
        }
        if (array_diff($results, array_keys(USED_SNOWMOBILE_INSPECTION_RESULTS)) !== []) {
            $errors['report_inspection_results'] = 'Выберите результаты проверки из списка.';
        }
    } elseif ($date !== '' || $results !== [] || $report['inspection_notes'] !== '') {
        $errors['report_inspection_status'] = 'Укажите, что проверка проведена, или очистите дату, результаты и замечания.';
    }
    return $errors;
}
