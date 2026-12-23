<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case New = 'New';
    case Assigned = 'Assigned';
    case InProgress = 'InProgress';
    case Completed = 'Completed';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Новая',
            self::Assigned => 'Назначен мастер',
            self::InProgress => 'В работе',
            self::Completed => 'Завершено',
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return match ($this) {
            self::New => $target === self::Assigned,
            self::Assigned => in_array($target, [self::New, self::InProgress], true),
            self::InProgress => $target === self::Completed,
            self::Completed => false,
        };
    }
}
