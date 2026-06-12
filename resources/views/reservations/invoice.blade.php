<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $reservation->id }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; color: #333; line-height: 1.6; padding: 2rem; max-width: 800px; margin: 0 auto; background: #fff; }
        .invoice-header { display: flex; justify-content: space-between; border-bottom: 2px solid #eee; padding-bottom: 2rem; margin-bottom: 2rem; }
        .invoice-title { font-size: 2.5rem; color: #6366f1; margin: 0; font-weight: 700; }
        .details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 3rem; }
        .box { background: #f8fafc; padding: 1.5rem; border-radius: 0.5rem; }
        h3 { margin-top: 0; color: #64748b; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8fafc; color: #64748b; font-weight: 600; }
        .total-row td { font-weight: 700; font-size: 1.2rem; color: #0f172a; border-top: 2px solid #cbd5e1; }
        .print-btn { background: #6366f1; color: white; border: none; padding: 1rem 2rem; border-radius: 0.5rem; cursor: pointer; font-size: 1rem; font-weight: 600; display: block; width: 100%; text-align: center; margin-top: 2rem; }
        @media print { .print-btn { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="invoice-header">
        <div>
            <h1 class="invoice-title">INVOICE</h1>
            <p>Invoice #{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}<br>
            Date: {{ now()->format('F j, Y') }}</p>
        </div>
        <div style="text-align: right;">
            <h2 style="margin:0;">✦ Hotel PMS</h2>
            <p>123 Luxury Ave.<br>City, Country<br>contact@hotelpms.com</p>
        </div>
    </div>

    <div class="details-grid">
        <div class="box">
            <h3>Billed To</h3>
            <p><strong>{{ $reservation->user->name }}</strong><br>
            {{ $reservation->user->email }}</p>
        </div>
        <div class="box">
            <h3>Stay Details</h3>
            <p><strong>Check-in:</strong> {{ \Carbon\Carbon::parse($reservation->check_in_date)->format('F j, Y') }}<br>
            <strong>Check-out:</strong> {{ \Carbon\Carbon::parse($reservation->check_out_date)->format('F j, Y') }}<br>
            <strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Nights</th>
                <th>Rate</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Room {{ $reservation->room->room_number }} ({{ ucfirst($reservation->room->type) }})</td>
                <td>{{ $reservation->nights }}</td>
                <td>${{ number_format($reservation->room->price_per_night, 2) }}</td>
                <td style="text-align: right;">${{ number_format($reservation->total_price, 2) }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="3" style="text-align: right;">Total Due</td>
                <td style="text-align: right;">${{ number_format($reservation->total_price, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <button class="print-btn" onclick="window.print()">Print Invoice</button>
</body>
</html>
