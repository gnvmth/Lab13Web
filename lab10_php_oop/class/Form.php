<?php
/**
 * Class Form - membangun form dinamis.
 * Tipe: text, textarea, select, radio, checkbox, password, date, email, number.
 * Opsi $attr per field: required, default, placeholder, rows, maxlength.
 */
class Form
{
    private $fields = [];
    private $hidden = [];
    private $values = [];
    private $errors = [];
    private $action;
    private $submit;

    private static $allowed = [
        "text", "textarea", "select", "radio", "checkbox",
        "password", "date", "email", "number"
    ];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $attr = [])
    {
        if (!in_array($type, self::$allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attr" => $attr
        ];
    }

    /** Field tersembunyi (mis. token CSRF). */
    public function addHidden($name, $value)
    {
        $this->hidden[$name] = $value;
    }

    /** Nilai yang ditampilkan kembali (data lama / data yang akan diubah). */
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    /** Pesan kesalahan per field: ["nama_field" => "pesan"]. */
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function current($field)
    {
        if (array_key_exists($field["name"], $this->values)) {
            return $this->values[$field["name"]];
        }
        return $field["attr"]["default"] ?? null;
    }

    private function isSelected($current, $v)
    {
        if (is_array($current)) {
            return in_array((string)$v, array_map('strval', $current), true);
        }
        return $current !== null && (string)$current === (string)$v;
    }

    private function htmlAttrs($attr, $keys)
    {
        $out = "";
        foreach ($keys as $k) {
            if (!isset($attr[$k]) || $attr[$k] === false) continue;
            if ($k === "required") { $out .= " required"; continue; }
            $out .= " " . $k . '="' . $this->e($attr[$k]) . '"';
        }
        return $out;
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        foreach ($this->hidden as $n => $v) {
            echo '<input type="hidden" name="' . $this->e($n) . '" value="' . $this->e($v) . '">';
        }
        echo '<table class="form-table">';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $attr = $field["attr"];
            $cur  = $this->current($field);
            $req  = !empty($attr["required"]);

            echo '<tr><td class="lbl"><label>' . $this->e($field["label"])
               . ($req ? ' <span class="req">*</span>' : '') . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="' . $this->e($attr["rows"] ?? 4) . '"'
                       . $this->htmlAttrs($attr, ["required", "placeholder"]) . '>'
                       . $this->e($cur) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $this->htmlAttrs($attr, ["required"]) . '>';
                    foreach ($field["options"] as $v => $label) {
                        echo '<option value="' . $this->e($v) . '"'
                           . ($this->isSelected($cur, $v) ? ' selected' : '') . '>'
                           . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        echo '<label class="opt"><input type="radio" name="' . $name
                           . '" value="' . $this->e($v) . '"'
                           . ($this->isSelected($cur, $v) ? ' checked' : '')
                           . ($req ? ' required' : '') . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    foreach ($field["options"] as $v => $label) {
                        echo '<label class="opt"><input type="checkbox" name="' . $name
                           . '[]" value="' . $this->e($v) . '"'
                           . ($this->isSelected($cur, $v) ? ' checked' : '')
                           . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    // Password tidak pernah ditampilkan kembali.
                    echo '<input type="password" name="' . $name . '"'
                       . $this->htmlAttrs($attr, ["required", "placeholder", "minlength"]) . '>';
                    break;

                default: // text, date, email, number
                    echo '<input type="' . $field["type"] . '" name="' . $name . '" value="'
                       . $this->e($cur) . '"'
                       . $this->htmlAttrs($attr, ["required", "placeholder", "maxlength"]) . '>';
            }

            if (!empty($this->errors[$field["name"]])) {
                echo '<div class="error">' . $this->e($this->errors[$field["name"]]) . '</div>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
