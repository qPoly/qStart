<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'preferences' => 'array',
            'password' => 'hashed',
        ];
    }

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    /**
     * Get columns configuration for users index page.
     */
    public function getPageColumns(): array
    {
        return [
            [
                'key' => 'id',
                'label' => 'ID',
                'width' => 1,
            ],
            [
                'key' => 'avatar',
                'label' => 'Avatar',
                'unsortable' => true,
                'width' => 1,
            ],
            [
                'key' => 'name',
                'label' => 'Naam',
                'visible' => true,
                'default' => 'asc',
            ],
            [
                'key' => 'email',
                'label' => 'E-mailadres',
                'visible' => true,
            ],
            [
                'key' => 'created_at',
                'label' => 'Aangemaakt op',
                'visible' => true,
            ],
            [
                'key' => 'updated_at',
                'label' => 'Aangepast op',
            ],
        ];
    }
}
