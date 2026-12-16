<?php

namespace Webkul\DeliveryTimeSlot\Enums;

enum TimeFormatEnum: string
{
    /**
     * 12-hour clock.
     */
    case TWELVE_HOURS = '12 hours';

    /**
     * 24-hour clock.
     */
    case TWENTY_FOUR_HOURS = '24 hours';

    /**
     * Get the options of the "Display Time Format" configuration field.
     */
    public static function options(): array
    {
        return array_map(fn (self $format) => [
            'title' => ucwords($format->value),
            'value' => $format->value,
        ], self::cases());
    }
}
