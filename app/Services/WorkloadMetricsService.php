<?php

namespace App\Services;

use App\Enums\ProjectStatus;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class WorkloadMetricsService
{
    /**
     * Build all metrics, leaderboard pagination, and velocity series for the workload view.
     *
     * @return array<string, mixed>
     */
    public function getWorkloadData(Request $request): array
    {
        $allUsers = $this->rankedUsers();
        $users = $this->paginateUsers($allUsers, $request);

        $totalActiveTickets = Ticket::openInActiveProjects()->count();
        $totalUnassignedTickets = Ticket::openInActiveProjects()->whereNull('assigned_to_id')->count();

        $projectId = $request->query('project_id');
        $velocityData = $this->weeklyVelocity($projectId ? (int) $projectId : null);

        $projects = Project::withoutTrashed()
            ->where('status', '!=', ProjectStatus::Closed->value)
            ->orderBy('name')
            ->get();

        return [
            'users' => $users,
            'allUsersCount' => $allUsers->count(),
            'totalActiveTickets' => $totalActiveTickets,
            'totalUnassignedTickets' => $totalUnassignedTickets,
            'totalAssignedTickets' => $totalActiveTickets - $totalUnassignedTickets,
            'heaviestUser' => $allUsers->first(),
            'velocityData' => $velocityData,
            'projects' => $projects,
        ];
    }

    /**
     * Load all users with active workload counts sorted heaviest to lightest.
     */
    protected function rankedUsers(): Collection
    {
        $today = Carbon::today();
        $closedTicket = TicketStatus::Closed->value;
        $closedProject = ProjectStatus::Closed->value;

        $activeProjectFilter = fn ($p) => $p->withoutTrashed()->where('status', '!=', $closedProject);

        $users = User::query()
            ->withCount([
                'ticketsAssigned as active_tickets_count' => function ($q) use ($closedTicket, $activeProjectFilter) {
                    $q->where('status', '!=', $closedTicket)->whereHas('project', $activeProjectFilter);
                },
                'ticketsAssigned as urgent_tickets_count' => function ($q) use ($closedTicket, $activeProjectFilter) {
                    $q->where('status', '!=', $closedTicket)
                        ->where('priority', TicketPriority::Urgent->value)
                        ->whereHas('project', $activeProjectFilter);
                },
                'ticketsAssigned as high_tickets_count' => function ($q) use ($closedTicket, $activeProjectFilter) {
                    $q->where('status', '!=', $closedTicket)
                        ->where('priority', TicketPriority::High->value)
                        ->whereHas('project', $activeProjectFilter);
                },
                'ticketsAssigned as overdue_tickets_count' => function ($q) use ($today, $closedTicket, $activeProjectFilter) {
                    $q->where('status', '!=', $closedTicket)
                        ->whereNotNull('due_date')
                        ->where('due_date', '<', $today)
                        ->whereHas('project', $activeProjectFilter);
                },
            ])
            ->get()
            ->sortByDesc('active_tickets_count')
            ->values();

        $users->each(function (User $user, int $idx): void {
            $user->workload_rank = $idx + 1;
        });

        return $users;
    }

    protected function paginateUsers(Collection $allUsers, Request $request, int $perPage = 10): LengthAwarePaginator
    {
        $currentPage = max(1, (int) $request->input('page', 1));
        $currentItems = $allUsers->slice(($currentPage - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator(
            $currentItems,
            $allUsers->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }

    /**
     * Compute created vs. closed ticket counts across the last 8 weeks.
     *
     * @return array<int, array{label: string, created: int, closed: int}>
     */
    protected function weeklyVelocity(?int $projectId = null): array
    {
        $now = Carbon::now()->endOfWeek(Carbon::SATURDAY);
        $weeks = [];

        for ($i = 7; $i >= 0; $i--) {
            $start = (clone $now)->subWeeks($i)->startOfWeek(Carbon::SUNDAY);
            $end = (clone $now)->subWeeks($i)->endOfWeek(Carbon::SATURDAY);

            $createdCount = Ticket::whereBetween('created_at', [$start, $end])
                ->when($projectId, fn ($q) => $q->where('project_id', $projectId))
                ->whereHas('project', fn ($q) => $q->withoutTrashed())
                ->count();

            $closedCount = Ticket::where('status', TicketStatus::Closed->value)
                ->whereBetween('updated_at', [$start, $end])
                ->when($projectId, fn ($q) => $q->where('project_id', $projectId))
                ->whereHas('project', fn ($q) => $q->withoutTrashed())
                ->count();

            $weeks[] = [
                'label' => $start->format('M d').' - '.$end->format('M d'),
                'created' => $createdCount,
                'closed' => $closedCount,
            ];
        }

        return $weeks;
    }
}
