<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait Trans
{
    // return name according language app
    public function TransName(): Attribute
    {
        return Attribute::make(
            get: function () {
                $name = $this->name; // هون Laravel يرجعه array تلقائياً بسبب الـ cast

                if (! is_array($name)) {
                    return null;
                }

                return $name[app()->currentLocale()] ?? null;
            }
        );
    }

    // return name lang:Arpic
    public function NameAr(): Attribute
    {
        return Attribute::make(get: fn () => $this->name['ar'] ?? null);
    }
    // return name lang:English

    public function NameEn(): Attribute
    {
        return Attribute::make(get: fn () => $this->name['en'] ?? null);
    }

    // content
    // return name according language app
    public function TransContent(): Attribute
    {
        return Attribute::make(get: fn () => json_decode($this->attributes['content'], true)[app()->currentLocale()] ?? null);
    }

    // return name lang:Arpic
    public function contentAr(): Attribute
    {
        return Attribute::make(get: fn () => $this->content['ar'] ?? null);
    }
    // return name lang:English

    public function contentEn(): Attribute
    {
        return Attribute::make(get: fn () => $this->content['en'] ?? null);
    }
}
