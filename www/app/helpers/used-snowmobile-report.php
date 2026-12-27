<?php

const USED_SNOWMOBILE_TEXT_LIMIT = 4000;
const USED_SNOWMOBILE_REPORT_OPTIONS = [
    'defects_status' => ['' => 'Сведения о дефектах не добавлены', 'none_found' => 'Дефекты не обнаружены', 'found' => 'Обнаружены дефекты'],
    'documents' => ['' => 'Сведения о документах не добавлены', 'psm' => 'Есть бумажный ПСМ', 'epsm' => 'Есть электронный ПСМ', 'missing' => 'ПСМ и ЭПСМ отсутствуют'],
    'inspection_status' => ['' => 'Сведения о проверке не добавлены', 'not_performed' => 'Проверка не проводилась', 'performed' => 'Проверка проведена'],
];
const USED_SNOWMOBILE_INSPECTION_AREAS = [
    'engine' => 'Двигатель',
    'transmission' => 'Трансмиссия',
    'chassis' => 'Ходовая часть',
    'electrical' => 'Электрика',
];
const USED_SNOWMOBILE_INSPECTION_RESULTS = [
    '' => 'Результат не указан',
    'ok' => 'Без замечаний',
    'issues' => 'Есть замечания',
    'not_checked' => 'Не проверено',
];

function isUsedSnowmobile(string $categorySlug, array $specifications): bool
{
    return $categorySlug === 'snowmobiles' && ($specifications['Состояние'] ?? '') === 'С пробегом';
}

function usedSnowmobileReportInput(): array
{
    $report = [];
    foreach (['condition_description', 'defects', 'inspection_notes'] as $field) {
        $key = 'report_' . $field;
        $report[$field] = is_string($_POST[$key] ?? null) ? postText($key) : '';
    }
    foreach (['defects_status', 'documents', 'inspection_status', 'inspection_date'] as $field) {
        $value = $_POST['report_' . $field] ?? '';
        $report[$field] = is_string($value) ? trim($value) : '';
    }
    $report['inspection_results'] = [];
    foreach (USED_SNOWMOBILE_INSPECTION_AREAS as $area => $label) {
        $value = $_POST['report_inspection_results'][$area] ?? '';
        if (is_string($value) && $value !== '') {
            $report['inspection_results'][$area] = $value;
        }
    }
    return $report;
}
