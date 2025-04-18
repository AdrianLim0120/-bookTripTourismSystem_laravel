<x-admin-header></x-admin-header>

<h1 style="text-align: center; margin: 20px 0;">Bookings for {{ $user->name }}</h1>

<div style="overflow-x: auto; padding: 0 20px;">
    @if($bookings->isEmpty())
        <div style="text-align: center; padding: 40px; font-size: 18px; color: #888;">
            This user does not have any bookings.
        </div>
    @else
        <table class="booking-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Quantity</th>
                    <th>Total Amount</th>
                    <th>Time Created</th>
                    <th>Package Name</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->package_id }}</td>
                        <td>{{ $booking->quantity }}</td>
                        <td>${{ number_format($booking->total_amount, 2) }}</td>
                        <td>{{ $booking->created_date }}</td>
                        <td>{{ $booking->package->package_name ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<style>
    .booking-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px auto;
        font-family: Arial, sans-serif;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .booking-table th,
    .booking-table td {
        padding: 12px 15px;
        border: 1px solid #ddd;
        text-align: center;
    }

    .booking-table th {
        background-color: #28a745;
        color: white;
    }

    .booking-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .booking-table tr:hover {
        background-color: #f1f1f1;
    }
</style>