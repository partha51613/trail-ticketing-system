<?php

namespace App\Models;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class TicketActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'field_changed',
        'old_value',
        'new_value',
    ];

    /**
     * Preloaded name maps to avoid N+1 queries when formatting activity logs.
     *
     * @var array{users: array<int|string, string>, projects: array<int|string, string>}
     */
    protected array $lookupMaps = [
        'users' => [],
        'projects' => [],
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    /**
     * Preload user and project names for a collection of activity logs in two batch queries.
     */
    public static function preloadLookups(iterable $logs): void
    {
        $logItems = collect($logs);
        if ($logItems->isEmpty()) {
            return;
        }

        $userIds = $logItems
            ->where('field_changed', 'assigned_to_id')
            ->flatMap(fn (self $log) => [$log->old_value, $log->new_value])
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $projectIds = $logItems
            ->where('field_changed', 'project_id')
            ->flatMap(fn (self $log) => [$log->old_value, $log->new_value])
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $users = $userIds->isNotEmpty()
            ? User::withTrashed()->whereIn('id', $userIds)->pluck('name', 'id')->all()
            : [];

        $projects = $projectIds->isNotEmpty()
            ? Project::withTrashed()->whereIn('id', $projectIds)->pluck('name', 'id')->all()
            : [];

        foreach ($logItems as $log) {
            $log->setLookupMaps($users, $projects);
        }
    }

    /**
     * @param  array<int|string, string>  $users
     * @param  array<int|string, string>  $projects
     */
    public function setLookupMaps(array $users, array $projects): void
    {
        $this->lookupMaps = [
            'users' => $users,
            'projects' => $projects,
        ];
    }

    public function getFormattedFieldAttribute(): string
    {
        return match ($this->field_changed) {
            'assigned_to_id' => 'assignee',
            'project_id' => 'project',
            'due_date' => 'due_date',
            'attachment_added' => 'attachment added',
            'attachment_removed' => 'attachment removed',
            default => str_replace('_', ' ', $this->field_changed),
        };
    }

    // Resolve raw IDs into friendly names
    public function formatValue(?string $value): string
    {
        if ($value === null || $value === '') {
            return $this->field_changed === 'attachment_added' || $this->field_changed === 'attachment_removed'
                ? 'none'
                : 'Unassigned';
        }

        if ($this->field_changed === 'description') {
            return Str::limit($value, 60);
        }

        if ($this->field_changed === 'assigned_to_id') {
            $name = $this->lookupMaps['users'][(int) $value]
                ?? User::withTrashed()->find($value)?->name;

            return $name ?? "User #{$value}";
        }

        if ($this->field_changed === 'project_id') {
            $name = $this->lookupMaps['projects'][(int) $value]
                ?? Project::withTrashed()->find($value)?->name;

            return $name ?? "Project #{$value}";
        }

        if ($this->field_changed === 'due_date') {
            try {
                return Carbon::parse($value)->timezone(config('app.timezone'))->format('d M Y');
            } catch (\Throwable) {
                return $value;
            }
        }

        if ($this->field_changed === 'status') {
            return TicketStatus::tryFrom($value)?->label() ?? ucwords(str_replace('_', ' ', $value));
        }

        if ($this->field_changed === 'priority') {
            return TicketPriority::tryFrom($value)?->label() ?? ucwords(str_replace('_', ' ', $value));
        }

        return $value;
    }
}
