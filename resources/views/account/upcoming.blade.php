<div>
    <h1>Upcoming Bookings</h1>

    @if ($upcoming->isEmpty())
        <p>No upcoming bookings.</p>
    @else
        <table class="user-upcoming">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Package</th>
                    <th>Quantity</th>
                    <th>Total Amount (RM)</th>
                    <th>Bought Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($upcoming as $booking)
                    <tr>
                        <td>{{ date('d M Y', strtotime($booking->package_date)) }}</td>
                        <td>{{ $booking->package_name }}</td>
                        <td>{{ $booking->quantity }}</td>
                        <td>{{ number_format($booking->total_amount, 2) }}</td>
                        <td>
                            {{ date(
                                'd M Y',
                                strtotime($booking->updated_date ?? $booking->created_date)
                            ) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $upcoming->links() }}
        </div>
    @endif
</div>

<style>
    .user-upcoming {
        width: 100%;
        border-collapse: collapse;
        margin: 20px auto;
        font-family: Arial, sans-serif;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .user-upcoming th,
    .user-upcoming td {
        padding: 12px 15px;
        border: 1px solid #ddd;
        text-align: center;
    }

    .user-upcoming th {
        background-color: #007BFF;
        color: white;
    }

    .user-upcoming tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .user-upcoming tr:hover {
        background-color: #f1f1f1;
    }

    .pagination {
        text-align: center;
        margin: 20px 0;
    }

    /* hide the default SVG arrows */
    .w-5 { display: none; }
</style>
