<?php
class Validator {
    private $dbHelper;
    private $errors = [];

    public function __construct(?DbHelper $dbHelper = null) { $this->dbHelper = $dbHelper; }

    public function required($field, $value) {
        if (trim((string)$value) === '') $this->errors[$field][] = 'Required field.';
    }

    public function pattern($field, $value, $pattern, $message) {
        if ($value !== '' && !preg_match($pattern, $value))
            $this->errors[$field][] = $message;
    }

    public function unique($field, $value, $table, $column, $exceptId = null) {
        if (!$this->dbHelper) return;
        if ($exceptId) {
            $row = $this->dbHelper->fetch("SELECT id FROM {$table} WHERE {$column} = ? AND id != ?", [$value, $exceptId]);
            if ($row) $this->errors[$field][] = 'Already exists.';
        } else {
            if ($this->dbHelper->exists($table, $column, $value))
                $this->errors[$field][] = 'Already exists.';
        }
    }

    public function hasErrors() { return !empty($this->errors); }
    public function getErrors() { return $this->errors; }
}
?>
