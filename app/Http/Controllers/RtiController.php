<?php

namespace App\Http\Controllers;

use App\Models\RegionalOffice;
use App\Models\RtiOfficer;
use Illuminate\Support\Facades\Schema;

/** Right to Information page: RTI officers of the Head Office and the regional offices (Admin → RTI Officers). */
class RtiController extends Controller
{
    public function index()
    {
        // Never break the page if the migration has not been run yet
        $officers = Schema::hasTable('rti_officers')
            ? RtiOfficer::published()->with('regionalOffice')->get()
            : collect();

        [$headOfficers, $regionalOfficers] = $officers->partition(fn (RtiOfficer $o) => $o->isHeadOffice());

        // Filter choices: only values that are actually used, in the usual order
        $offices = $regionalOfficers->pluck('regionalOffice')->filter()->unique('id')
            ->sortBy(fn (RegionalOffice $o) => [array_search($o->province, array_keys(RegionalOffice::PROVINCES)), $o->sort_order])
            ->values();
        $districts = array_values(array_intersect(array_keys(RtiOfficer::DISTRICTS), $officers->pluck('district')->filter()->all()));
        $provinces = array_values(array_intersect(array_keys(RegionalOffice::PROVINCES), $officers->pluck('province')->filter()->all()));
        $types = array_values(array_intersect(array_keys(RtiOfficer::TYPES), $officers->pluck('rti_type')->all()));

        return view('rti', [
            'headOfficers' => $headOfficers->values(),
            'regionalOfficers' => $regionalOfficers->values(),
            'offices' => $offices,
            'districts' => $districts,
            'provinces' => $provinces,
            'types' => $types,
        ]);
    }
}
