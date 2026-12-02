<?php
class Form
{
    private $fields = [];
    private $errors = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $extra: ["required" => true, "default" => "nilai atau array"]
     */
    public function addField($name, $label, $type = "text", $options = [], $extra = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "hidden"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options,
            "required" => !empty($extra["required"]),
            "default" => $extra["default"] ?? ""
        ];
    }

    /** Pesan error per field: ["nama_field" => "pesan"] */
    public function setErrors($errors)
    {
        $this->errors = (array)$errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';

        // Field hidden dicetak di luar tabel (HTML valid)
        foreach ($this->fields as $field) {
            if ($field["type"] === "hidden") {
                echo '<input type="hidden" name="' . $this->e($field["name"])
                   . '" value="' . $this->e($field["default"]) . '">';
            }
        }

        echo '<table>';
        foreach ($this->fields as $field) {
            if ($field["type"] === "hidden") continue;

            $name = $this->e($field["name"]);
            $req  = $field["required"] ? " required" : "";
            $def  = $field["default"];
            $star = $field["required"] ? ' <span style="color:red">*</span>' : '';

            echo '<tr><td style="vertical-align:top"><label>' . $this->e($field["label"]) . $star
               . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4" cols="50"' . $req . '>'
                       . $this->e($def) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$def) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                           . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$def) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name
                           . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                           . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $defs = array_map('strval', (array)$def);
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $defs, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name
                           . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                           . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;
                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                       . $this->e($def) . '"' . $req . '>';
                    break;
                default:
                    echo '<input type="text" name="' . $name . '" value="'
                       . $this->e($def) . '"' . $req . '>';
            }

            if (!empty($this->errors[$field["name"]])) {
                echo '<br><span style="color:red">' . $this->e($this->errors[$field["name"]]) . '</span>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'
           . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
