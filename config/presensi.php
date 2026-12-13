<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Attendance Radius
    |--------------------------------------------------------------------------
    |
    | Maximum distance (in meters) between the attendee's coordinates and the
    | event location for a check-in to be accepted. This is enforced on the
    | server so the radius cannot be bypassed from the browser.
    |
    */

    'attendance_radius_meters' => (int) env('ATTENDANCE_RADIUS_METERS', 200),

];
