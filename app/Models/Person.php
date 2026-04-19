<?php

namespace App\Models;

use App\Enums\PersonColor;
use Database\Factories\PersonFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    /** @use HasFactory<PersonFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'birth_date',
        'emoji',
        'color',
        'is_me',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'is_me' => 'boolean',
            'color' => PersonColor::class,
        ];
    }
}
