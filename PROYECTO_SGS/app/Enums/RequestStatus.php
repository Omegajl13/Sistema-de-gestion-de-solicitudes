<?php

namespace App\Enums;

enum RequestStatus: string
{
    case Received   = 'received';
    case InProgress = 'in_progress';
    case Resolved   = 'resolved';
    case Rejected   = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Received   => 'Recibida',
            self::InProgress => 'En proceso',
            self::Resolved   => 'Resuelta',
            self::Rejected   => 'Rechazada',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Received   => 'bg-blue-100 text-blue-800',
            self::InProgress => 'bg-amber-100 text-amber-800',
            self::Resolved   => 'bg-green-100 text-green-800',
            self::Rejected   => 'bg-red-100 text-red-800',
        };
    }

    /** @return array<int, RequestStatus> */
public function allowedTransitions(): array
{
    return match ($this) {
        self::Received   => [self::InProgress, self::Rejected],
        self::InProgress => [self::Resolved, self::Rejected],
        self::Resolved, self::Rejected => [], // estados finales
    };
}

public function canTransitionTo(self $to): bool
{
    return in_array($to, $this->allowedTransitions(), true);
}
}