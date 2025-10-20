<?php

namespace App\Traits;

use Illuminate\Support\Facades\Crypt;

trait Encryptable{
    public function setAttribute($key, $value){
        $attributes = $this->getEncryptableAttributes();

        if (in_array($key, $attributes) && !is_null($value)) {
            $value = Crypt::encryptString($value);
        }

        return parent::setAttribute($key, $value);
    }

    public function getAttribute($key)
    {
        $value = parent::getAttribute($key);
        $attributes = $this->getEncryptableAttributes();

        if (in_array($key, $attributes) && !is_null($value)) {
            return Crypt::decryptString($value);
        }

        return $value;
    }

    // Definisikan atribut yang perlu dienkripsi di model yang menggunakan trait ini
    protected function getEncryptableAttributes(){
        return property_exists($this, 'encryptable') ? $this->encryptable : [];
    }
}
