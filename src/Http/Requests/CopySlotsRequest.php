<?php

namespace Webkul\DeliveryTimeSlot\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CopySlotsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'from_date' => ['required', 'date_format:Y-m-d'],
            'to_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'different:from_date'],
        ];
    }

    /**
     * Get the custom messages for the validation rules.
     */
    public function messages(): array
    {
        return [
            'to_date.after_or_equal' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.past-date'),
            'to_date.different' => trans('delivery_time_slot::app.admin.delivery-time-slot.copy.same-date'),
        ];
    }
}
