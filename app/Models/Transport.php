<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transport extends Model
{
    protected $fillable = [
        'school_id',
        'vehicle_number',
        'driver_name',
        'driver_email',
        'driver_password',
        'route_description',
        'capacity',
        'gps_id',
        'current_location',
        'last_updated',
        'estimated_arrival_time',
        'status'
    ];

    /**
     * Get the school that owns the transport.
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the students associated with the transport.
     */
    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_transport')
            ->withPivot('start_date', 'status')
            ->withTimestamps();
    }

    /**
     * Get the available seats in the transport
     */
    public function getAvailableSeatsAttribute()
    {
        $activeStudents = $this->students()->wherePivot('status', 'active')->count();
        return max(0, $this->capacity - $activeStudents);
    }

    /**
     * Check if the transport is currently active
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Update the current location of the transport
     */
    public function updateLocation($latitude, $longitude)
    {
        $this->current_location = $latitude . ',' . $longitude;
        $this->last_updated = now();
        $this->save();

        return $this;
    }

    /**
     * Get the current location as an array [latitude, longitude]
     */
    public function getCurrentLocationArray()
    {
        if (empty($this->current_location)) {
            return [0, 0];
        }

        $parts = explode(',', $this->current_location);
        if (count($parts) !== 2) {
            return [0, 0];
        }

        return [floatval($parts[0]), floatval($parts[1])];
    }

    /**
     * Update the estimated arrival time
     */
    public function updateEstimatedArrivalTime($estimatedTime)
    {
        $this->estimated_arrival_time = $estimatedTime;
        $this->save();

        return $this;
    }
    public function routes() {
        return $this->belongsToMany(Route::class);
    }

    /**
     * Get the driver (user) assigned to the transport.
     */
    public function driver()
    {
        return $this->belongsTo(\App\Models\User::class, 'driver_id');
    }
}
