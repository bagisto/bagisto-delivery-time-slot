<?php

namespace Webkul\DeliveryTimeSlot\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SlotRequest extends FormRequest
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
            'id' => ['nullable', 'integer'],
            'delivery_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'time_delivery_quota' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'boolean'],
        ];
    }

    /**
     * Get the custom messages for the validation rules.
     */
    public function messages(): array
    {
        return [
            'delivery_date.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.delivery-date-required'),
            'delivery_date.after_or_equal' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.past-date'),
            'start_time.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.start-time-required'),
            'end_time.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.end-time-required'),
            'end_time.after' => trans('delivery_time_slot::app.admin.delivery-time-slot.end-time-exception'),
        ];
    }
}
