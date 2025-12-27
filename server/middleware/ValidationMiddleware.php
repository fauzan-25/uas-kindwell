<?php
/**
 * Validation Middleware
 * Validate request data
 */
class ValidationMiddleware
{
    /**
     * Validate required fields
     */
    public static function validate($data, $rules)
    {
        $errors = [];

        foreach ($rules as $field => $fieldRules) {
            $value = isset($data[$field]) ? $data[$field] : null;

            foreach ($fieldRules as $rule) {
                $error = self::applyRule($field, $value, $rule, $data);

                if ($error) {
                    $errors[$field] = $error;
                    break; // Stop at first error for this field
                }
            }
        }

        if (!empty($errors)) {
            Response::validationError($errors);
        }

        return true;
    }

    /**
     * Apply validation rule
     */
    private static function applyRule($field, $value, $rule, $allData)
    {
        // Parse rule (e.g., "min:3" -> ["min", "3"])
        $ruleParts = explode(':', $rule);
        $ruleName = $ruleParts[0];
        $ruleParam = isset($ruleParts[1]) ? $ruleParts[1] : null;

        switch ($ruleName) {
            case 'required':
                if (empty($value) && $value !== '0') {
                    return ucfirst($field) . ' is required';
                }
                break;

            case 'email':
                if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    return ucfirst($field) . ' must be a valid email address';
                }
                break;

            case 'min':
                if ($value && strlen($value) < $ruleParam) {
                    return ucfirst($field) . ' must be at least ' . $ruleParam . ' characters';
                }
                break;

            case 'max':
                if ($value && strlen($value) > $ruleParam) {
                    return ucfirst($field) . ' must not exceed ' . $ruleParam . ' characters';
                }
                break;

            case 'numeric':
                if ($value && !is_numeric($value)) {
                    return ucfirst($field) . ' must be a number';
                }
                break;

            case 'integer':
                if ($value && !filter_var($value, FILTER_VALIDATE_INT)) {
                    return ucfirst($field) . ' must be an integer';
                }
                break;

            case 'in':
                $allowedValues = explode(',', $ruleParam);
                if ($value && !in_array($value, $allowedValues)) {
                    return ucfirst($field) . ' must be one of: ' . implode(', ', $allowedValues);
                }
                break;

            case 'confirmed':
                $confirmField = $field . '_confirmation';
                if ($value && (!isset($allData[$confirmField]) || $value !== $allData[$confirmField])) {
                    return ucfirst($field) . ' confirmation does not match';
                }
                break;

            case 'unique':
                // Format: unique:table,column
                list($table, $column) = explode(',', $ruleParam);
                if ($value && self::checkUnique($table, $column, $value)) {
                    return ucfirst($field) . ' already exists';
                }
                break;
        }

        return null;
    }

    /**
     * Check if value is unique in database
     */
    private static function checkUnique($table, $column, $value)
    {
        global $pdo;

        $stmt = $pdo->prepare("SELECT COUNT(*) FROM $table WHERE $column = ?");
        $stmt->execute([$value]);

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Sanitize input data
     */
    public static function sanitize($data)
    {
        if (is_array($data)) {
            return array_map([self::class, 'sanitize'], $data);
        }

        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
}
