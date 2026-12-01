<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public const ADMIN_SLUG = 'administrator';

    protected $fillable = ['name', 'slug', 'description', 'permissions'];

    protected $casts = [
        'permissions' => 'array',
        'is_system'   => 'boolean',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function isAdministrator(): bool
    {
        return $this->slug === self::ADMIN_SLUG;
    }

    /** Module keys this role may open (Administrator: all of them). */
    public function modules(): array
    {
        $all = array_keys(config('admin_modules.modules', []));
        return $this->isAdministrator() ? $all : array_values(array_intersect($all, (array) $this->permissions));
    }

    public function allows(string $module): bool
    {
        return in_array($module, $this->modules(), true);
    }
}
