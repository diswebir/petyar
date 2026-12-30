<?php
namespace App\Modules\Monitoring\Enums;
/** The 6 operational activity channels (audit_logs is the 7th, separate stream). */
enum LogChannel: string
{
    case System = 'system';
    case Activity = 'activity';
    case Auth = 'auth';
    case Error = 'error';
    case Booking = 'booking';
    case Backup = 'backup';
}
