<?php

namespace App\Enums;

enum TicketStatus: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Waiting = 'waiting';
    case Blocked = 'blocked';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::New => __('New'),
            self::InProgress => __('In Progress'),
            self::Waiting => __('Waiting'),
            self::Blocked => __('Blocked'),
            self::Closed => __('Closed'),
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::New => 'bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 border-blue-200/60 dark:border-blue-800/50',
            self::InProgress => 'bg-brand-50 dark:bg-brand-950/40 text-brand-700 dark:text-brand-300 border-brand-200/60 dark:border-brand-800/50',
            self::Waiting => 'bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300 border-purple-200/60 dark:border-purple-800/50',
            self::Blocked => 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border-rose-200/60 dark:border-rose-800/50',
            self::Closed => 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border-emerald-200/60 dark:border-emerald-800/50',
        };
    }

    public function dotClass(): string
    {
        return match ($this) {
            self::New => 'bg-blue-500',
            self::InProgress => 'bg-brand-500',
            self::Waiting => 'bg-purple-500',
            self::Blocked => 'bg-rose-500',
            self::Closed => 'bg-emerald-500',
        };
    }

    /**
     * @return array<int, self>
     */
    public static function activeCases(): array
    {
        return [
            self::New,
            self::InProgress,
            self::Waiting,
            self::Blocked,
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function options(bool $includeClosed = true): array
    {
        $cases = $includeClosed ? self::cases() : self::activeCases();
        $options = [];

        foreach ($cases as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
