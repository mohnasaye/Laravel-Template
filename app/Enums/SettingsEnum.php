<?php

namespace App\Enums;

enum SettingsEnum: string
{
    case SMS_EXPIRED_AT_HOURS = 'sms_expired_at_hours';
    case SITE_LOGO = 'site_logo';
    case PAYMENT_GATEWAY = 'payment_gateway';
}
