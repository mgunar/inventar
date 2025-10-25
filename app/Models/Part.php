<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;

class Part extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'serialnumber',
        'car_id',
    ];

    /**
     * Vzťah: Jeden Part patrí jednému Car
     */
    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Validácia atribútov
     */
    public static function validate(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'serialnumber' => ['required', 'string', 'max:255'],
            'car_id' => ['required', 'exists:cars,id'],
        ]);
    }
}
