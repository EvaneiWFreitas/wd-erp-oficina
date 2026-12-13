<?php
namespace App\Core;

class Validator
{
    public static function validate(array $data, array $rules): array
    {
        $errors = [];
        foreach ($rules as $field => $ruleString) {
            $value = $data[$field] ?? null;
            $label = str_replace('_', ' ', $field);
            $ruleList = explode('|', $ruleString);
            $isRequired = in_array('required', $ruleList, true);
            if (($value === null || $value === '') && !$isRequired) continue;
            foreach ($ruleList as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);
                $fail = null;
                switch ($name) {
                    case 'required':
                        if (trim((string)$value) === '') $fail = 'O campo ' . $label . ' é obrigatório.';
                        break;
                    case 'email':
                        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) $fail = 'Informe um e-mail válido.';
                        break;
                    case 'numeric':
                        if (!is_numeric(str_replace(',', '.', (string)$value))) $fail = 'O campo ' . $label . ' deve ser numérico.';
                        break;
                    case 'integer':
                        if (filter_var($value, FILTER_VALIDATE_INT) === false) $fail = 'O campo ' . $label . ' deve ser um número inteiro.';
                        break;
                    case 'date':
                        if (strtotime((string)$value) === false) $fail = 'Data inválida em ' . $label . '.';
                        break;
                    case 'max':
                        if (mb_strlen(trim((string)$value)) > (int)$param) $fail = 'O campo ' . $label . ' deve ter no máximo ' . (int)$param . ' caracteres.';
                        break;
                    case 'min':
                        if (mb_strlen(trim((string)$value)) < (int)$param) $fail = 'O campo ' . $label . ' deve ter no mínimo ' . (int)$param . ' caracteres.';
                        break;
                    case 'in':
                        $allowed = explode(',', (string)$param);
                        if (!in_array((string)$value, $allowed, true)) $fail = 'Valor inválido em ' . $label . '.';
                        break;
                    case 'unique':
                        $p = explode(',', (string)$param);
                        $table = $p[0] ?? '';
                        $col = $p[1] ?? '';
                        $ignore = $p[2] ?? null;
                        if ($table && $col) {
                            $sql = 'SELECT COUNT(*) FROM `' . $table . '` WHERE `' . $col . '` = ?';
                            $params = [$value];
                            if ($ignore !== null && $ignore !== '') {
                                $sql .= ' AND id <> ?';
                                $params[] = (int)$ignore;
                            }
                            if ((int)Database::value($sql, $params) > 0) $fail = 'Já existe um registro com este ' . $label . '.';
                        }
                        break;
                }
                if ($fail) {
                    $errors[$field] = $fail;
                    break;
                }
            }
        }
        return $errors;
    }
}
