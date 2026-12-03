<?php

return [
    'required' => 'Поле «:attribute» обязательно для заполнения.',
    'string' => 'Поле «:attribute» должно быть текстом.',
    'numeric' => 'Поле «:attribute» должно быть числом.',
    'integer' => 'Поле «:attribute» должно быть целым числом.',
    'boolean' => 'Поле «:attribute» должно быть истинным или ложным.',
    'min' => [
        'numeric' => 'Поле «:attribute» должно быть не меньше :min.',
        'string' => 'Поле «:attribute» должно быть не короче :min символов.',
    ],
    'max' => [
        'numeric' => 'Поле «:attribute» должно быть не больше :max.',
        'string' => 'Поле «:attribute» должно быть не длиннее :max символов.',
    ],
    'between' => [
        'numeric' => 'Поле «:attribute» должно быть от :min до :max.',
    ],
    'exists' => 'Выбранное значение для «:attribute» некорректно.',
    'unique' => 'Значение «:attribute» уже используется.',
    'image' => 'Файл «:attribute» должен быть изображением.',
    'mimes' => 'Файл «:attribute» должен быть формата: :values.',
    'email' => 'Поле «:attribute» должно быть корректным email.',
    'confirmed' => 'Подтверждение поля «:attribute» не совпадает.',
    'date' => 'Поле «:attribute» должно быть корректной датой.',
];