<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Models\Ticket;
use App\Models\TicketActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // 1. Metric Stats Cards (for open tickets in active projects)
        $assignedCount = Ticket::openInActiveProjects()
            ->where('assigned_to_id', $user->id)
            ->count();

        $createdCount = Ticket::openInActiveProjects()
            ->where('created_by_id', $user->id)
            ->count();

        $watchedCount = Ticket::openInActiveProjects()
            ->whereHas('watchers', fn ($query) => $query->where('user_id', $user->id))
            ->count();

        $urgentQuery = Ticket::openInActiveProjects()
            ->whereIn('priority', [TicketPriority::Urgent->value, TicketPriority::High->value]);

        if (! $user->isAdmin()) {
            $urgentQuery->where(function ($query) use ($user) {
                $query->where('assigned_to_id', $user->id)
                    ->orWhere('created_by_id', $user->id)
                    ->orWhereHas('project.managers', fn ($m) => $m->where('users.id', $user->id));
            });
        }
        $urgentCount = $urgentQuery->count();

        // 2. High Priority / Needs Attention Tickets
        $attentionTicketsQuery = Ticket::openInActiveProjects()
            ->with(['project', 'assignedTo', 'creator']);

        if ($user->isAdmin()) {
            $attentionTicketsQuery->whereIn('priority', [
                TicketPriority::Urgent->value,
                TicketPriority::High->value,
                TicketPriority::Medium->value,
            ]);
        } else {
            $attentionTicketsQuery->where(function ($query) use ($user) {
                $query->where('assigned_to_id', $user->id)
                    ->orWhere(function ($pmQuery) use ($user) {
                        $pmQuery->whereHas('project.managers', fn ($m) => $m->where('users.id', $user->id))
                            ->whereIn('priority', [TicketPriority::Urgent->value, TicketPriority::High->value]);
                    });
            });
        }

        $attentionTickets = $attentionTicketsQuery
            ->orderByRaw("CASE priority
                WHEN 'urgent' THEN 1
                WHEN 'high' THEN 2
                WHEN 'medium' THEN 3
                WHEN 'low' THEN 4
                ELSE 5
            END")
            ->orderBy('due_date', 'asc')
            ->limit(8)
            ->get();

        // 3. Recent Activity Logs
        $activityLogsQuery = TicketActivityLog::with(['ticket.project', 'user'])
            ->whereHas('ticket')
            ->latest();

        if (! $user->isAdmin()) {
            $activityLogsQuery->whereHas('ticket', function ($query) use ($user) {
                $query->where('assigned_to_id', $user->id)
                    ->orWhere('created_by_id', $user->id)
                    ->orWhereHas('watchers', fn ($w) => $w->where('user_id', $user->id))
                    ->orWhereHas('project.managers', fn ($m) => $m->where('users.id', $user->id));
            });
        }

        $recentActivities = $activityLogsQuery->limit(8)->get();
        TicketActivityLog::preloadLookups($recentActivities);

        return view('dashboard', [
            'assignedCount' => $assignedCount,
            'createdCount' => $createdCount,
            'watchedCount' => $watchedCount,
            'urgentCount' => $urgentCount,
            'attentionTickets' => $attentionTickets,
            'recentActivities' => $recentActivities,
        ]);
    }
}
