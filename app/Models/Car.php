<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'registration_number',
        'is_registered',
    ];

    protected $casts = [
        'is_registered' => 'boolean',
    ];

    /**
     * Vzťah: Jeden Car má viac Part
     */
    public function parts()
    {
        return $this->hasMany(Part::class);
    }

    /**
     * Validácia atribútov
     */
    public static function validate(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'is_registered' => ['required', 'boolean'],
            'registration_number' => [
                Rule::requiredIf(fn () => !empty($data['is_registered'])),
                'nullable',
                'string',
                'max:255'
            ],
        ]);
    }
}
