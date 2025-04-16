<h1>This is the booking of {{ $userId }}</h1>

<table border=1>
    <tr>
        <td>id</td>
        <td>Quantity</td>
        <td>Total Amount</td>
        <td>Time Created</td>
        <td>Package Name</td>
        <!-- <td>Booking</td> -->
    </tr>
    @foreach($bookings as $booking)
        <tr>
            <td>{{$booking->package_id}}</td>
            <td>{{$booking->quantity}}</td>
            <td>{{$booking->total_amount}}</td>
            <td>{{$booking->created_date}}</td>
            @foreach($packages as $package)
                <td>{{$package->package_name}}</td>
            @endforeach
        </tr>
    @endforeach
</table>