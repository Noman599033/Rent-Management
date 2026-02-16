<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Property;
use App\Models\Room;
use App\Models\Tenant;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRooms = Room::count();
        $activeTenants = Tenant::where('is_active', true)->count();
        $occupancyRate = $totalRooms > 0 ? ($activeTenants / $totalRooms) * 100 : 0;
        
        $month = date('n');
        $year = date('Y');
        
        $monthlyBills = Bill::where('month', $month)->where('year', $year)->get();
        $collectedThisMonth = $monthlyBills->sum('paid_amount');
        $dueThisMonth = $monthlyBills->sum('total_amount') - $collectedThisMonth;
        
        $totalOutstandingDue = Bill::where('status', '!=', 'paid')->get()->map(function ($bill) {
            return $bill->total_amount - $bill->paid_amount;
        })->sum();

        $recentBills = Bill::with('tenant.rooms.property')->latest()->take(5)->get();
        $properties = Property::withCount('rooms')->get();

        return view('dashboard', compact(
            'totalRooms', 'activeTenants', 'occupancyRate', 
            'collectedThisMonth', 'dueThisMonth', 'totalOutstandingDue',
            'recentBills', 'properties'
        ));
    }
}
