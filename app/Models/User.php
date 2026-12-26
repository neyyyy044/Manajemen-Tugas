<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'theme',
        'default_sort',
        'default_filter',
        'per_page',
        'reminder_enabled',
        'reminder_days',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'reminder_enabled' => 'boolean',
        ];
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // URL foto profil (null kalau belum upload)
    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : null;
    }

        public function dueSoonTasks()
    {
        if (! $this->reminder_enabled) {
            return collect();
        }

        $batas = today()->addDays((int) ($this->reminder_days ?? 3))->toDateString();

        return $this->tasks()
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<=', $batas)
            ->orderBy('due_date')
            ->get()
            ->reject(fn ($t) => in_array(strtolower((string) $t->status), ['selesai', 'done', 'completed']) || $t->is_completed)
            ->values();
    }
}
