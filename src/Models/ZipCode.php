<?php

namespace Webkul\DeliveryTimeSlot\Models;

use Illuminate\Database\Eloquent\Model;
use Webkul\DeliveryTimeSlot\Contracts\ZipCode as ZipCodeContract;

class ZipCode extends Model implements ZipCodeContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'delivery_time_slots_zip_codes';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'zip_from',
        'zip_to',
        'status',
    ];
}
