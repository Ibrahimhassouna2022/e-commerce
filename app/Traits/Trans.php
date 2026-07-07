<?php
namespace App\Traits;
use Illuminate\Database\Eloquent\Casts\Attribute;
 

trait Trans{
 
// return name according language app
public function TransName():Attribute {
return Attribute::make(
        get: function () {
            // Check if name attribute exists and is a valid string
            $nameData = $this->attributes['name'] ?? null;
            if (!$nameData || !is_string($nameData)) {
                return null;
            }

            // Safely decode the JSON data
            $decoded = json_decode($nameData, true);
            if (!is_array($decoded)) {
                return null;
            }

            // Return the translation or fall back to null
            return $decoded[app()->currentLocale()] ?? null;
        }
    );
}
 
// return name lang:Arpic
function NameAr() : Attribute {
    return Attribute::make(get:fn()=>json_decode($this->attributes['name'],true)['ar']??null,);
}
// return name lang:English

function NameEn():Attribute {
    return Attribute::make(get:fn()=>json_decode($this->attributes['name'],true)['en']??null,);
}
// content 
// return name according language app
public function TransContent():Attribute {
    return
     Attribute::make(get: fn()=>
     json_decode($this->attributes['content'], true)[app()->currentLocale()]??null,);
}
 
// return name lang:Arpic
function contentAr() : Attribute {
    return Attribute::make(get:fn()=>json_decode($this->attributes['content'],true)['ar']??null,);
}
// return name lang:English

function contentEn():Attribute {
    return Attribute::make(get:fn()=>json_decode($this->attributes['content'],true)['en']??null,);
}

}