<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

#[Fillable(['title', 'start', 'early_bird_price', 'price_multiplier', 'early_bird_until'])]
class Event extends Model
{
    /** @use HasFactory<\Database\Factories\EventFactory> */
    use HasFactory;

    public function registrationStats()
    {
        return DB::select("
            SELECT
                events.id,
                events.title,
                COUNT(registrations.user_id) AS registrations_count
            FROM events
            LEFT JOIN registrations
                ON events.id = registrations.event_id
            GROUP BY events.id, events.title
        ");
    }
}
