<?php

namespace Webkul\DeliveryTimeSlot\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\DeliveryTimeSlot\Contracts\ZipCode;

class ZipCodeRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ZipCode::class;
    }

    /**
     * Whether the given zip code falls inside an active serviceable range.
     *
     * Digit-only bounds and zip codes are compared as numbers, so a range of 100-2000 covers 300;
     * anything else is compared as text, as stored.
     */
    public function isServiceable(string $zipcode): bool
    {
        $zipcode = trim($zipcode);

        return $this->model->newQuery()
            ->where('status', 1)
            ->get(['zip_from', 'zip_to'])
            ->contains(function ($range) use ($zipcode) {
                if (
                    ctype_digit($zipcode)
                    && ctype_digit((string) $range->zip_from)
                    && ctype_digit((string) $range->zip_to)
                ) {
                    return (int) $range->zip_from <= (int) $zipcode
                        && (int) $zipcode <= (int) $range->zip_to;
                }

                return strcmp($range->zip_from, $zipcode) <= 0
                    && strcmp($zipcode, $range->zip_to) <= 0;
            });
    }
}
