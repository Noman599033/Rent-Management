<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Tenant;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $query = Bill::with('tenant.rooms.property')->orderBy('year', 'desc')->orderBy('month', 'desc');
        
        if ($request->month) {
            $query->where('month', $request->month);
        }
        if ($request->year) {
            $query->where('year', $request->year);
        }

        $bills = $query->paginate(20);
        return view('bills.index', compact('bills'));
    }

    public function showGenerate()
    {
        return view('bills.generate');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer',
        ]);

        $tenants = Tenant::where('is_active', true)->with('rooms')->get();
        $generated = 0;
        $skipped = 0;

        foreach ($tenants as $tenant) {
            // Check if bill already exists
            $exists = Bill::where('tenant_id', $tenant->id)
                ->where('month', $request->month)
                ->where('year', $request->year)
                ->exists();

            if (!$exists) {
                $rentAmount = $tenant->rooms->sum('rent_amount');
                $utilityBill = $tenant->rooms->sum('utility_bill');
                $internetBill = $tenant->internet_bill;
                $totalAmount = $rentAmount + $utilityBill + $internetBill;

                Bill::create([
                    'tenant_id' => $tenant->id,
                    'month' => $request->month,
                    'year' => $request->year,
                    'rent_amount' => $rentAmount,
                    'utility_bill' => $utilityBill,
                    'internet_bill' => $internetBill,
                    'total_amount' => $totalAmount,
                    'paid_amount' => 0,
                    'status' => 'unpaid',
                ]);
                $generated++;
            } else {
                $skipped++;
            }
        }

        return redirect()->route('bills.index')->with('success', "Bills generated: $generated, Skipped: $skipped");
    }

    public function updatePayment(Request $request, Bill $bill)
    {
        $request->validate([
            'paid_amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
        ]);

        $totalPaid = $bill->paid_amount + $request->paid_amount;
        $status = 'partial';
        
        if ($totalPaid >= $bill->total_amount) {
            $status = 'paid';
        } elseif ($totalPaid <= 0) {
            $status = 'unpaid';
        }

        $bill->update([
            'paid_amount' => $totalPaid,
            'status' => $status,
            'payment_date' => $request->payment_date,
        ]);

        \App\Models\Payment::create([
            'tenant_id' => $bill->tenant_id,
            'bill_id' => $bill->id,
            'amount' => $request->paid_amount,
            'payment_date' => $request->payment_date,
            'note' => 'Manual payment for ' . date('F Y', mktime(0,0,0, $bill->month, 1, $bill->year))
        ]);

        return redirect()->back()->with('success', 'Payment updated successfully');
    }
}
