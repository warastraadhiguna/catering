<?php

namespace App\Observers;

use App\Models\EventDetail;
use Illuminate\Support\Facades\DB;

class EventDetailObserver
{
    /**
     * Handle the EventDetail "created" event.
     */
    public function created(EventDetail $eventDetail): void
    {
        DB::transaction(function () use ($eventDetail) {
            DB::insert(
                "INSERT INTO event_equipment_details (event_detail_id, equipment_id, note, quantity, created_at, updated_at)
                    SELECT ?, equipment_id, '', default_quantity, now(), now() FROM equipment_sets where service_type_id=?",
                [$eventDetail->id, $eventDetail->service_type_id]
            );
        });
    }

    /**
     * Handle the EventDetail "updated" event.
     */
    public function updated(EventDetail $eventDetail): void
    {
        // if ($eventDetail->wasChanged('equipment_set_id') && $eventDetail->equipment_set_id) {
        //     DB::insert(
        //         "INSERT INTO event_equipment_details (event_detail_id, equipment_id, note, quantity, created_at, updated_at)
        //         SELECT ?, es2.equipment_id, NULL, es2.default_quantity, NOW(), NOW()
        //         FROM equipment_sets es1
        //         JOIN equipment_sets es2
        //         ON es2.service_type_id = es1.service_type_id
        //         WHERE es1.id = ?
        //         AND NOT EXISTS (
        //             SELECT 1 FROM event_equipment_details d
        //             WHERE d.event_detail_id = ?
        //             AND d.equipment_id = es2.equipment_id
        //         )",
        //         [$eventDetail->id, $eventDetail->equipment_set_id, $eventDetail->id]
        //     );
        // }
    }

    /**
     * Handle the EventDetail "deleted" event.
     */
    public function deleted(EventDetail $eventDetail): void
    {
        //
    }

    /**
     * Handle the EventDetail "restored" event.
     */
    public function restored(EventDetail $eventDetail): void
    {
        //
    }

    /**
     * Handle the EventDetail "force deleted" event.
     */
    public function forceDeleted(EventDetail $eventDetail): void
    {
        //
    }
}
