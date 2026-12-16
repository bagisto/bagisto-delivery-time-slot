<?php

namespace Webkul\DeliveryTimeSlot\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class DeliveryTimeSlotRequest extends FormRequest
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
            'minimum_time_required' => ['required'],
            'delivery_date' => ['required', 'array'],
            'delivery_date.*' => ['required'],
            'delivery_day' => ['required', 'array'],
            'delivery_day.*' => ['required'],
            'start_time' => ['required', 'array'],
            'start_time.*' => ['required'],
            'end_time' => ['required', 'array'],
            'end_time.*' => ['required'],
            'time_delivery_quota' => ['required', 'array'],
            'time_delivery_quota.*' => ['required', 'numeric', 'min:1'],
            'status' => ['required', 'array'],
            'status.*' => ['required'],
        ];
    }

    /**
     * Get the custom messages for the validation rules.
     */
    public function messages(): array
    {
        return [
            'minimum_time_required.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.minimum-time-required'),

            'delivery_date.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.delivery-date-required'),
            'delivery_date.array' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.delivery-date-array'),
            'delivery_date.*.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.delivery-date-each'),

            'delivery_day.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.delivery-day-required'),
            'delivery_day.array' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.delivery-day-array'),
            'delivery_day.*.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.delivery-day-each'),

            'start_time.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.start-time-required'),
            'start_time.array' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.start-time-array'),
            'start_time.*.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.start-time-each'),

            'end_time.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.end-time-required'),
            'end_time.array' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.end-time-array'),
            'end_time.*.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.end-time-each'),

            'time_delivery_quota.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.quota-required'),
            'time_delivery_quota.array' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.quota-array'),
            'time_delivery_quota.*.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.quota-each'),
            'time_delivery_quota.*.numeric' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.quota-numeric'),
            'time_delivery_quota.*.min' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.quota-min'),

            'status.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.status-required'),
            'status.array' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.status-array'),
            'status.*.required' => trans('delivery_time_slot::app.admin.delivery-time-slot.errors.status-each'),
        ];
    }

    /**
     * Flash the first validation error, so the admin toast shows it, and redirect back.
     */
    protected function failedValidation(Validator $validator): never
    {
        session()->flash('error', $validator->errors()->first());

        throw new HttpResponseException(
            redirect()->back()->withErrors($validator)->withInput()
        );
    }
}
