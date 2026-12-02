<?php

namespace App\Models;

use Database\Factories\InfoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['section', 'setting_key', 'label', 'value', 'is_active', 'sort_order'])]
class Info extends Model
{
    /** @use HasFactory<InfoFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
