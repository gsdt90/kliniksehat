<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'name' => [
            'required' => ':Attribute harus diisi!',
        ],
        'username' => [
            'required' => ':Attribute harus diisi!',
            'unique' => ':Attribute ini sudah digunakan!'
        ],
        'email' => [
            'required' => ':Attribute harus diisi!',
            'unique' => ':Attribute ini sudah digunakan!',
        ],
        'role_id' => [
            'required' => 'Pilih :Attribute terlebih dahulu!'
        ],
        'password' => [
            'required' => ':attribute harus diisi!',
            'min' => ':Attribute tidak boleh kurang dari :min karakter!',
        ],
        'str_number' => [
            'unique' => ':Attribute ini sudah digunakan!',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
