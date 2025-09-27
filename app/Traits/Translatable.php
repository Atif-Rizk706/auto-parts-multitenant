<?php
namespace App\Traits;

trait Translatable
{
    public function translateName($name)
    {
        $locale = app()->getLocale();

        if (is_array($name) && isset($name[$locale])) {
            return $name[$locale];
        }

        return is_array($name) ? ($name['en'] ?? reset($name)) : $name;
    }
}