<?php

namespace App\Models;

use Database\Factories\OrganisationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'logo_path'])]
class Organisation extends Model
{
    /** @use HasFactory<OrganisationFactory> */
    use HasFactory, SoftDeletes;

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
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
                'key' => 'logo',
                'label' => 'Logo',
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
