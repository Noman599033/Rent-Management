<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Tenant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('rooms.property')->get();
        $rooms = Room::with('property')->get();
        // Separate list for the 'Add Tenant' dropdown to only show active rooms
        $activeRooms = $rooms->where('active_yn', 'Y')->whereNull('tenant_id');
        
        return view('tenants.index', compact('tenants', 'rooms', 'activeRooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_ids' => 'required|array',
            'room_ids.*' => 'exists:rooms,id',
            'name' => 'required',
            'phone' => 'nullable',
            'advance_amount' => 'required|numeric',
            'previous_due' => 'required|numeric',
            'move_in_date' => 'required|date',
            'nid_attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $data = $request->except(['nid_attachment', 'room_ids']);
        $data['use_internet'] = $request->has('use_internet');
        
        // Get internet bill from settings if enabled
        if ($data['use_internet']) {
            $data['internet_bill'] = \App\Models\Setting::get('default_internet_bill', 0);
        } else {
            $data['internet_bill'] = 0;
        }
        
        if ($request->hasFile('nid_attachment')) {
            $data['nid_path'] = $request->file('nid_attachment')->store('tenants', 'public');
        }

        $tenant = Tenant::create($data);
        
        // Associate selected rooms with the tenant
        Room::whereIn('id', $request->room_ids)->update(['tenant_id' => $tenant->id]);

        return redirect()->route('tenants.index')->with('success', 'Tenant added successfully');
    }

    public function update(Request $request, Tenant $tenant)
    {
        $request->validate([
            'room_ids' => 'required|array',
            'room_ids.*' => 'exists:rooms,id',
            'name' => 'required',
            'phone' => 'nullable',
            'advance_amount' => 'required|numeric',
            'previous_due' => 'required|numeric',
            'move_in_date' => 'required|date',
            'nid_attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $data = $request->except(['nid_attachment', 'room_ids', '_token', '_method']);
        $data['use_internet'] = $request->has('use_internet');
        
        if ($data['use_internet']) {
            $data['internet_bill'] = \App\Models\Setting::get('default_internet_bill', 0);
        } else {
            $data['internet_bill'] = 0;
        }
        
        if ($request->hasFile('nid_attachment')) {
            if ($tenant->nid_path) {
                Storage::disk('public')->delete($tenant->nid_path);
            }
            $data['nid_path'] = $request->file('nid_attachment')->store('tenants', 'public');
        }

        $tenant->update($data);

        // Remove old room associations and set new ones
        Room::where('tenant_id', $tenant->id)->update(['tenant_id' => null]);
        Room::whereIn('id', $request->room_ids)->update(['tenant_id' => $tenant->id]);

        return redirect()->route('tenants.index')->with('success', 'Tenant updated successfully');
    }

    public function destroy(Tenant $tenant)
    {
        if ($tenant->nid_path) {
            Storage::disk('public')->delete($tenant->nid_path);
        }
        $tenant->delete();
        return redirect()->route('tenants.index')->with('success', 'Tenant removed successfully');
    }

    public function showReport(Tenant $tenant)
    {
        $tenant->load(['rooms.property', 'bills', 'payments']);
        
        $totalBilled = $tenant->bills->sum('total_amount') + $tenant->previous_due;
        $totalPaid = $tenant->payments->sum('amount');
        $totalDue = $totalBilled - $totalPaid;

        return view('tenants.report', compact('tenant', 'totalBilled', 'totalPaid', 'totalDue'));
    }

    public function downloadReport(Tenant $tenant)
    {
        $tenant->load(['rooms.property', 'bills', 'payments']);
        
        $totalBilled = $tenant->bills->sum('total_amount') + $tenant->previous_due;
        $totalPaid = $tenant->payments->sum('amount');
        $totalDue = $totalBilled - $totalPaid;

        $pdf = Pdf::loadView('reports.tenant_summary', compact('tenant', 'totalBilled', 'totalPaid', 'totalDue'));
        return $pdf->download('report_'.$tenant->name.'.pdf');
    }

    public function payDue(Request $request, Tenant $tenant)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'note' => 'nullable|string'
        ]);

        $remainingAmount = $request->amount;

        // 1. Try to pay off oldest unpaid bills first
        $unpaidBills = Bill::where('tenant_id', $tenant->id)
            ->where('status', '!=', 'paid')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        foreach ($unpaidBills as $bill) {
            if ($remainingAmount <= 0) break;

            $billDue = $bill->total_amount - $bill->paid_amount;
            $paymentForBill = min($remainingAmount, $billDue);

            $bill->paid_amount += $paymentForBill;
            $bill->status = ($bill->paid_amount >= $bill->total_amount) ? 'paid' : 'partial';
            $bill->payment_date = $request->payment_date;
            $bill->save();

            Payment::create([
                'tenant_id' => $tenant->id,
                'bill_id' => $bill->id,
                'amount' => $paymentForBill,
                'payment_date' => $request->payment_date,
                'note' => $request->note . " (Auto-allocated to " . date('F Y', mktime(0,0,0, $bill->month, 1)) . " bill)"
            ]);

            $remainingAmount -= $paymentForBill;
        }

        // 2. If there's still money left (maybe paying towards previous year due or future credit), record it as general payment
        if ($remainingAmount > 0) {
            Payment::create([
                'tenant_id' => $tenant->id,
                'amount' => $remainingAmount,
                'payment_date' => $request->payment_date,
                'note' => $request->note . " (General/Extra Payment)"
            ]);
        }

        return redirect()->back()->with('success', 'Payment recorded and allocated successfully');
    }
}
