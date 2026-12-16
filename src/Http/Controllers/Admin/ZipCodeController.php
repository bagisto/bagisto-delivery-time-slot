<?php

namespace Webkul\DeliveryTimeSlot\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\DeliveryTimeSlot\DataGrids\Admin\ZipCodeDataGrid;
use Webkul\DeliveryTimeSlot\Repositories\ZipCodeRepository;

class ZipCodeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(protected ZipCodeRepository $zipCodeRepository) {}

    /**
     * Display datagrid of zip codes.
     */
    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            return datagrid(ZipCodeDataGrid::class)->process();
        }

        return view('delivery_time_slot::admin.zipcodes.index');
    }

    /**
     * Store a new zip code range.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'zip_from' => 'required|numeric|digits_between:1,20',
            'zip_to' => 'required|numeric|digits_between:1,20|gte:zip_from',
            'status' => 'required|boolean',
        ]);

        Event::dispatch('delivery_time_slot.zipcode.create.before');

        $zipcode = $this->zipCodeRepository->create($validated);

        Event::dispatch('delivery_time_slot.zipcode.create.after', $zipcode);

        return new JsonResponse([
            'message' => trans('delivery_time_slot::app.admin.zipcode.create-success'),
        ]);
    }

    /**
     * Update an existing zip code range.
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'zip_from' => 'required|numeric|digits_between:1,20',
            'zip_to' => 'required|numeric|digits_between:1,20|gte:zip_from',
            'status' => 'required|boolean',
        ]);

        $id = (int) $validated['id'];

        $this->zipCodeRepository->findOrFail($id);

        Event::dispatch('delivery_time_slot.zipcode.update.before', $id);

        $zipcode = $this->zipCodeRepository->update(Arr::except($validated, 'id'), $id);

        Event::dispatch('delivery_time_slot.zipcode.update.after', $zipcode);

        return new JsonResponse([
            'message' => trans('delivery_time_slot::app.admin.zipcode.update-success'),
        ]);
    }

    /**
     * Delete a single zip code.
     */
    public function destroy(int $id): JsonResponse
    {
        Event::dispatch('delivery_time_slot.zipcode.delete.before', $id);

        $this->zipCodeRepository->delete($id);

        Event::dispatch('delivery_time_slot.zipcode.delete.after', $id);

        return response()->json(['message' => trans('delivery_time_slot::app.admin.zipcode.delete-success')]);
    }

    /**
     * Delete the selected zip codes.
     */
    public function massDelete(Request $request): JsonResponse
    {
        $indices = $request->validate([
            'indices' => ['required', 'array', 'min:1'],
            'indices.*' => ['required', 'integer'],
        ])['indices'];

        foreach ($indices as $id) {
            Event::dispatch('delivery_time_slot.zipcode.delete.before', $id);
        }

        $this->zipCodeRepository->whereIn('id', $indices)->delete();

        foreach ($indices as $id) {
            Event::dispatch('delivery_time_slot.zipcode.delete.after', $id);
        }

        return response()->json(['message' => trans('delivery_time_slot::app.admin.zipcode.delete-success')]);
    }

    /**
     * Update the status of the selected zip codes.
     */
    public function massUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'indices' => ['required', 'array', 'min:1'],
            'indices.*' => ['required', 'integer'],
            'value' => ['required', 'boolean'],
        ]);

        $indices = $validated['indices'];

        $status = (int) $validated['value'];

        foreach ($indices as $id) {
            Event::dispatch('delivery_time_slot.zipcode.update.before', $id);

            $zipcode = $this->zipCodeRepository->update(['status' => $status], $id);

            Event::dispatch('delivery_time_slot.zipcode.update.after', $zipcode);
        }

        return response()->json(['message' => trans('delivery_time_slot::app.admin.zipcode.update-success')]);
    }
}
