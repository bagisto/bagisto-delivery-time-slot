<?php

namespace Webkul\DeliveryTimeSlot\Http\Controllers\Shop\API;

use Illuminate\Http\JsonResponse;
use Webkul\DeliveryTimeSlot\Repositories\ZipCodeRepository;
use Webkul\Shop\Http\Controllers\API\APIController;

class ProductController extends APIController
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected OnepageController $onepage,
        protected ZipCodeRepository $zipCodeRepository
    ) {}

    /**
     * Get the delivery slots on offer when the given zip code is serviceable.
     *
     * The zip code only gates serviceability: slots are not per zip code, so a serviceable area is
     * offered the same slots as checkout.
     */
    public function getZipDeliverySlots(): JsonResponse
    {
        $zipcode = request()->validate([
            'zipcode' => 'required|string|max:255',
        ])['zipcode'];

        if (! $this->zipCodeRepository->isServiceable($zipcode)) {
            return new JsonResponse([
                'success' => false,
                'message' => trans('delivery_time_slot::app.shop.no-slots'),
            ]);
        }

        $slots = $this->onepage->getDeliveryTimeSlots();

        return new JsonResponse([
            'success' => empty($slots['SlotsNotAvailable']),
            'slots' => $slots['slots'] ?? [],
        ]);
    }
}
