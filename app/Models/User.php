<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\QueuedResetPasswordNotification;
use Carbon\CarbonInterface;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\DatabaseNotificationCollection;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
/**
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string $role
 * @property string $email
 * @property string|null $phone_number
 * @property bool $is_banned
 * @property string|null $password
 * @property string|null $remember_token
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property Carbon|null $email_verified_at
 * @property-read Collection<int, ConnectedAccount> $connectedAccounts
 * @property-read int|null $connected_accounts_count
 * @property-read DatabaseNotificationCollection<int, DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 *
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereIsBanned($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhoneNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
class User extends Authenticatable implements FilamentUser, HasAvatar, HasName
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    // Security-sensitive attributes (role, is_banned, email_verified_at) are
    // intentionally NOT mass-assignable; set them via forceFill() or explicit
    // assignment in authorized code paths only.
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'password',
        'profile_image',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_banned' => 'boolean',
        ];
    }

    /**
     * Get the user's full name.
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn() => trim("{$this->first_name} {$this->last_name}"),
        );
    }

    /**
     * Get avatar URL or SVG initial avatar if no image uploaded.
     */
    protected function profileImageUrl(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $path = $this->profile_image;

                // Only storage keys are trusted here. Never pass through raw
                // http(s)/data: URLs — a stored arbitrary URL would be rendered
                // directly into <img> tags across the app (XSS/tracking risk).
                if ($path && ! str_contains($path, '://') && ! str_starts_with($path, 'data:')) {
                    /** @var FilesystemAdapter $disk */
                    $disk = Storage::disk('supabase');
                    return $disk->url($path);
                }

                // Fallback avatar with the user's first initial
                $initial = strtoupper(
                    substr(
                        trim((string) $this->first_name) ?: 'C',
                        0,
                        1
                    )
                );

                $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" width="80" height="80">'
                    . '<circle cx="40" cy="40" r="40" fill="#305CDE"/>'
                    . '<text x="50%" y="54%" text-anchor="middle" dominant-baseline="middle" '
                    . 'font-family="sans-serif" font-size="34" font-weight="700" fill="#ffffff">'
                    . htmlspecialchars($initial)
                    . '</text>'
                    . '</svg>';

                return 'data:image/svg+xml;base64,' . base64_encode($svg);
            },
        );
    }

    /**
     * Get the avatar URL displayed in the Filament admin panel.
     */
    public function getFilamentAvatarUrl(): ?string
    {
        return $this->profile_image_url;
    }

    /**
     * Get the appropriate dashboard route based on user role.
     */
    public function getRedirectRoute(): string
    {
        return $this->role === 'admin' ? '/vin_admin_print_scan_dashboard' : '/';
    }

    /**
     * Determine if the user can access the Filament panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin' && !$this->is_banned;
    }

    /**
     * Get the name displayed in the Filament admin panel.
     */
    public function getFilamentName(): string
    {
        return trim("{$this->first_name} {$this->last_name}") ?: ($this->email ?? 'Admin');
    }

    //  Relationships

    /**
     * All inquiries sent by this user.
     */
    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    /**
     * Connected social accounts for this user.
     */
    public function connectedAccounts()
    {
        return $this->hasMany(ConnectedAccount::class);
    }

    public function hasPassword(): bool
    {
        return !is_null($this->password);
    }
    /**
     * Send the password reset notification via background queue.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new QueuedResetPasswordNotification($token));
    }


}
