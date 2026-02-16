<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tenant Summary - {{ $tenant->name }}</title>
    <style>
        @page { margin: 40px; }
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 13px; 
            color: #1e293b; 
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .header { 
            border-bottom: 3px solid #2563eb; 
            padding-bottom: 20px; 
            margin-bottom: 30px; 
        }
        .header table { width: 100%; }
        .brand { font-size: 28px; font-weight: bold; color: #2563eb; margin: 0; }
        .report-title { font-size: 14px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; margin-top: 5px; }
        
        .section-header { 
            background: #f8fafc; 
            padding: 8px 12px; 
            border-left: 5px solid #2563eb; 
            font-weight: bold; 
            text-transform: uppercase; 
            font-size: 12px; 
            margin: 25px 0 15px 0;
            color: #334155;
        }
        
        .info-table, .data-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px; 
        }
        .info-table td { padding: 8px 0; vertical-align: top; }
        .label { color: #64748b; font-weight: bold; width: 140px; }
        .value { color: #0f172a; font-weight: 500; }

        .data-table th { 
            background: #f1f5f9; 
            color: #475569; 
            padding: 10px; 
            text-align: left; 
            border-bottom: 2px solid #e2e8f0;
            font-size: 11px;
            text-transform: uppercase;
        }
        .data-table td { 
            padding: 10px; 
            border-bottom: 1px solid #f1f5f9; 
        }
        
        .summary-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .total-row { 
            font-size: 16px; 
            font-weight: bold; 
            background: #eff6ff;
            color: #1e40af;
        }
        .text-danger { color: #dc2626; }
        .text-success { color: #16a34a; }
        .text-end { text-align: right; }
        
        .footer { 
            margin-top: 50px; 
            text-align: center; 
            font-size: 10px; 
            color: #94a3b8; 
            border-top: 1px solid #f1f5f9;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td>
                    <div class="brand">RentPro</div>
                    <div class="report-title">Financial Summary Report</div>
                </td>
                <td class="text-end" style="vertical-align: bottom;">
                    <div style="color: #64748b;">Generated: {{ date('M d, Y') }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section-header">Tenant Information</div>
    <table class="info-table">
        <tr>
            <td class="label">Name:</td>
            <td class="value">{{ $tenant->name }}</td>
            <td class="label">Phone:</td>
            <td class="value">{{ $tenant->phone ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Location:</td>
            <td class="value">
                @foreach($tenant->rooms as $room)
                    {{ $room->property->property_code }} - {{ $room->room_name }}@if(!$loop->last), @endif
                @endforeach
            </td>
            <td class="label">Joined:</td>
            <td class="value">{{ \Carbon\Carbon::parse($tenant->move_in_date)->format('M d, Y') }}</td>
        </tr>
    </table>

    <div class="section-header">Financial Status</div>
    <div class="summary-card">
        <table style="width: 100%;">
            <tr>
                <td style="padding-bottom: 10px;">Initial Arrears:</td>
                <td class="text-end" style="padding-bottom: 10px;">${{ number_format($tenant->previous_due, 2) }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 10px;">Total Monthly Invoices:</td>
                <td class="text-end" style="padding-bottom: 10px;">${{ number_format($tenant->bills->sum('total_amount'), 2) }}</td>
            </tr>
            <tr style="border-top: 1px solid #cbd5e1;">
                <td style="padding-top: 10px; font-weight: bold;">Gross Total Billed:</td>
                <td class="text-end" style="padding-top: 10px; font-weight: bold;">${{ number_format($totalBilled, 2) }}</td>
            </tr>
            <tr>
                <td style="color: #16a34a; padding-bottom: 15px;">Total Payments Received:</td>
                <td class="text-end" style="color: #16a34a; font-weight: bold;">- ${{ number_format($totalPaid, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td style="padding: 15px; border-radius: 4px 0 0 4px;">CURRENT OUTSTANDING BALANCE:</td>
                <td class="text-end" style="padding: 15px; border-radius: 0 4px 4px 0;">${{ number_format($totalDue, 2) }}</td>
            </tr>
        </table>
    </div>

    @if($tenant->bills->where('status', '!=', 'paid')->isNotEmpty())
    <div class="section-header">Outstanding Bills Detail</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Billing Period</th>
                <th class="text-end">Monthly Total</th>
                <th class="text-end">Paid</th>
                <th class="text-end">Balance Due</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tenant->bills->where('status', '!=', 'paid')->sortBy('month') as $bill)
            <tr>
                <td>{{ date('F Y', mktime(0,0,0, $bill->month, 1)) }}</td>
                <td class="text-end">${{ number_format($bill->total_amount, 2) }}</td>
                <td class="text-end text-success">${{ number_format($bill->paid_amount, 2) }}</td>
                <td class="text-end text-danger fw-bold">${{ number_format($bill->total_amount - $bill->paid_amount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="section-header">Last 10 Payments</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Execution Date</th>
                <th class="text-end">Amount</th>
                <th>Method</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tenant->payments->sortByDesc('payment_date')->take(10) as $payment)
            <tr>
                <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('M d, Y') }}</td>
                <td class="text-end text-success" style="font-weight: bold;">${{ number_format($payment->amount, 2) }}</td>
                <td style="text-transform: uppercase; font-size: 10px;">{{ $payment->payment_method ?? 'CASH' }}</td>
                <td style="color: #64748b; font-size: 10px;">{{ $payment->note }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; color: #94a3b8; padding: 20px;">No payment records found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>This document serves as an official summary of accounts as of {{ date('F d, Y') }}.</p>
        <p>RentPro Property Management System • Confidential Report</p>
    </div>
</body>
</html>
