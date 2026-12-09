<?php
// Class Form sederhana (Praktikum 10)
class Form
{
    private $action;
    private $method;
    private $fields = [];

    public function __construct($action = "", $method = "post")
    {
        $this->action = $action;
        $this->method = $method;
    }

    public function addField($name, $label, $type = "text", $value = "")
    {
        $this->fields[] = compact("name", "label", "type", "value");
    }

    public function render($submitText = "Simpan")
    {
        $h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, "UTF-8");
        echo '<form method="' . $h($this->method) . '" action="' . $h($this->action) . '">';
        foreach ($this->fields as $f) {
            echo '<label>' . $h($f["label"]) . '</label>';
            if ($f["type"] === "textarea") {
                echo '<textarea name="' . $h($f["name"]) . '" rows="6" required>' . $h($f["value"]) . '</textarea>';
            } else {
                echo '<input type="' . $h($f["type"]) . '" name="' . $h($f["name"])
                    . '" value="' . $h($f["value"]) . '" required>';
            }
        }
        echo '<button type="submit">' . $h($submitText) . '</button></form>';
    }
}
