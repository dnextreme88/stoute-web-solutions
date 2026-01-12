<?php

namespace App\Models;

use App\Models\Team;
use App\Models\Role;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Cashier\Billable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use Billable;
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'current_team_id',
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
        ];
    }

    /**
     * Force the creation of a new team when a user is created.
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($user) {
            $team = Team::create([
                'name' => $user->name . "'s Team",
                'accounting_email' => $user->email,
            ]);

            DB::table('team_members')->insert([
                'team_id' => $team->id,
                'user_id' => $user->id,
                'role' => 'owner',
            ]);

            // Set the user's current team
            $user->update(['current_team_id' => $team->id]);
        });
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    /**
     * Get all of the user's teams
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'team_members')
            ->using(Role::class)
            ->as('role')
            ->withPivot('role');
    }

    /**
     * Get the current team the user is viewing.
     */
    public function currentTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'current_team_id');
    }

    /**
     * Get the current team the user is viewing based on the URL.
     */
    public function getCurrentTeamFromUrl(): ?Team
    {
        $urlSegments = explode('/', request()->path());
        $currentTeamId = $urlSegments[0] ?? null;

        if ($currentTeamId) {
            $team = Team::where('unique_id', $currentTeamId)->first();

            if ($team && $this->current_team_id !== $team->id) {
                $this->setCurrentTeam($team);
            }

            return $team;
        }

        return $this->currentTeam()->first();
    }

    public function setCurrentTeam(Team $team): void
    {
        $this->update(['current_team_id' => $team->id]);
    }
}
