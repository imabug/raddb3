<?php

namespace App\Models;

use App\Enums\Role;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // 'email_verified_at' => 'datetime',
            // 'password' => 'hashed',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'role' => Role::class,
        ];
    }

    /**
     * Relationships
     */
    public function testDate(): BelongsToMany
    {
        return $this->belongsToMany(
            related: TestDate::class,
            table: 'testdate_user',
            foreignPivotKey: 'user_id',
            relatedPivotKey: 'testdate_id')
            ->withTimestamps()
            ->using(TestDateUser::class)
            ->chaperone('user', 'testDate');
    }
}
