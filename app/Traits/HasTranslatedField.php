<?php

namespace App\Traits;

trait HasTranslatedField
{
    public function translateField($field)
    {
        $locale = app()->getLocale();
        $value = json_decode($this->{$field}, true);

        return $value[$locale] ?? $value['ar'] ?? '';
    }
}
