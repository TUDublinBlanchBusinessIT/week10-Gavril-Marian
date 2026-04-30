<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        DB::table('booking')->insert([
            'MemberID' => $request->memberid,
            'BookingDate' => $request->bookingdate,
            'StartTime' => $request->starttime,
            'EndTime' => $request->endtime,
            'CourtID' => $request->courtid,
        ]);

        return redirect()->back();
    }
}