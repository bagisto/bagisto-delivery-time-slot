<?php

namespace Webkul\DeliveryTimeSlot\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DeliveryTimeSlotMiddleware
{
    /**
     * Answer 404 while the delivery time slot feature is disabled.
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_if(! core()->getConfigData('delivery_time_slot.settings.general.enable_time_slot'), 404);

        return $next($request);
    }
}
