<?php
IncludeModuleLangFile(__FILE__);

class DevComplexProperty
{
    public static function GetUserTypeDescription()
    {
        return [
            'PROPERTY_TYPE' => 'S',
            'USER_TYPE' => 'dev_complex',
            'DESCRIPTION' => GetMessage('DEV_CPROP_NAME'),
            'GetPropertyFieldHtml' => [__CLASS__, 'GetPropertyFieldHtml'],
            'GetSettingsHTML' => [__CLASS__, 'GetSettingsHTML'],
            'PrepareSettings' => [__CLASS__, 'PrepareSettings'],
            'ConvertToDB' => [__CLASS__, 'ConvertToDB'],
            'ConvertFromDB' => [__CLASS__, 'ConvertFromDB']
        ];
    }

    public static function PrepareSettings($property)
    {
        $fields = [];
        foreach (($property['USER_TYPE_SETTINGS'] ?? []) as $key => $field) {
            if (!is_array($field) || trim($field['TITLE'] ?? '') === '') {
                continue;
            }
            $fields[$key] = [
                'TITLE' => trim($field['TITLE']),
                'TYPE' => in_array($field['TYPE'] ?? '', ['string', 'text', 'html']) ? $field['TYPE'] : 'string'
            ];
        }
        return $fields;
    }

    public static function GetSettingsHTML($property, $control, &$propertyFields)
    {
        $propertyFields = ['USER_TYPE_SETTINGS_TITLE' => GetMessage('DEV_CPROP_FIELDS')];
        $html = '<tr><td colspan="2"><table><tr><th>' . GetMessage('DEV_CPROP_TITLE') . '</th><th>' . GetMessage('DEV_CPROP_TYPE') . '</th></tr>';
        for ($i = 0; $i < 5; $i++) {
            $field = $property['USER_TYPE_SETTINGS'][$i] ?? [];
            $name = htmlspecialcharsbx($control['NAME'] . '[' . $i . ']');
            $html .= '<tr><td><input name="' . $name . '[TITLE]" value="' . htmlspecialcharsbx($field['TITLE'] ?? '') . '"></td><td><select name="' . $name . '[TYPE]">';
            foreach (['string' => GetMessage('DEV_CPROP_STRING'), 'text' => GetMessage('DEV_CPROP_TEXT'), 'html' => GetMessage('DEV_CPROP_HTML')] as $type => $title) {
                $selected = ($field['TYPE'] ?? '') === $type ? ' selected' : '';
                $html .= '<option value="' . $type . '"' . $selected . '>' . $title . '</option>';
            }
            $html .= '</select></td></tr>';
        }
        return $html . '</table></td></tr>';
    }

    public static function GetPropertyFieldHtml($property, $value, $control)
    {
        $html = '';
        foreach (($property['USER_TYPE_SETTINGS'] ?? []) as $key => $field) {
            $name = $control['VALUE'] . '[' . $key . ']';
            $text = (string)($value['VALUE'][$key] ?? '');
            $html .= '<div><b>' . htmlspecialcharsbx($field['TITLE']) . '</b><br>';
            if ($field['TYPE'] === 'html' && CModule::IncludeModule('fileman')) {
                ob_start();
                CFileMan::AddHTMLEditorFrame($name, $text, $name . '_TYPE', 'html', ['height' => 200]);
                $html .= ob_get_clean();
            } elseif ($field['TYPE'] === 'text' || $field['TYPE'] === 'html') {
                $html .= '<textarea name="' . htmlspecialcharsbx($name) . '" rows="4">' . htmlspecialcharsbx($text) . '</textarea>';
            } else {
                $html .= '<input type="text" name="' . htmlspecialcharsbx($name) . '" value="' . htmlspecialcharsbx($text) . '">';
            }
            $html .= '</div><br>';
        }
        return $html;
    }

    public static function ConvertToDB($property, $value)
    {
        if (!is_array($value['VALUE'])) {
            return $value;
        }
        $fields = array_filter($value['VALUE'], 'is_string');
        $value['VALUE'] = array_filter($fields) ? json_encode($fields, JSON_UNESCAPED_UNICODE) : '';
        return $value;
    }

    public static function ConvertFromDB($property, $value)
    {
        $value['VALUE'] = json_decode((string)$value['VALUE'], true) ?: [];
        return $value;
    }
}
