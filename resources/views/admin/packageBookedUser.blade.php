<x-admin-header />

<div class="booking-details-container">
    <div class="booking-header">
        <h1>Users who booked: {{ $package->package_name }}</h1>
        <a href="{{ route('admin') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Packages
        </a>
    </div>

    <div class="package-info-card">
        <h3>Package Details</h3>
        <p>{{ $package->description }}</p>
        <div class="package-meta">
            <span class="price">Price: RM {{ number_format($package->price, 2) }}</span>
        </div>
    </div>

    <h2 class="booking-subheader">Booked by:</h2>

    <div class="booking-table-container">
        <table class="booking-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Contact Number</th>
                    <th>Booking Date</th>
                    <th>Quantity</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->contact_number }}</td>
                    <td>
                        @foreach($user->bookings->where('package_id', $package->package_id) as $booking)
                            <span class="booking-date">{{ $booking->updated_date ?? $booking->created_date }}</span><br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($user->bookings->where('package_id', $package->package_id) as $booking)
                            {{ $booking->quantity }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($user->bookings->where('package_id', $package->package_id) as $booking)
                            RM {{ number_format($booking->total_amount, 2) }}<br>
                        @endforeach
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
    /* Base styles */
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f7f7f7;
        padding: 20px;
    }

    .booking-details-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .booking-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .booking-header h1 {
        margin: 0;
        color: #2b2b2b;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 8px 15px;
        background-color: #6c757d;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        transition: background-color 0.3s;
    }

    .btn-back:hover {
        background-color: #5a6268;
    }

    /* Package info card */
    .package-info-card {
        background-color: white;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 30px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .package-info-card h3 {
        margin-top: 0;
        color: #2b2b2b;
    }

    .package-meta {
        margin-top: 15px;
    }

    .price {
        font-weight: bold;
        color: #28a745;
    }

    /* Booking table */
    .booking-subheader {
        color: #2b2b2b;
        margin: 30px 0 15px 0;
    }

    .booking-table-container {
        background-color: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        overflow-x: auto;
    }

    .booking-table {
        width: 100%;
        border-collapse: collapse;
    }

    .booking-table th {
        background-color: #f8f9fa;
        color: #495057;
        padding: 12px 15px;
        text-align: left;
        border-bottom: 2px solid #dee2e6;
    }

    .booking-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #dee2e6;
        vertical-align: top;
    }

    .booking-table tr:hover {
        background-color: #f8f9fa;
    }

    .booking-date {
        display: inline-block;
        padding: 3px 8px;
        background-color: #e9ecef;
        border-radius: 4px;
        font-size: 0.85rem;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .booking-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .booking-table th, 
        .booking-table td {
            padding: 8px 10px;
            font-size: 0.9rem;
        }
    }
</style>