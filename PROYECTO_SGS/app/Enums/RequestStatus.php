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
}