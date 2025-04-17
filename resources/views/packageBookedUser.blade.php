<h1>Users who booked: {{ $package->package_name }}</h1>
<p><strong>Package Details:</strong> {{ $package->description }}</p>
<p><strong>Price:</strong> {{ $package->price }}</p>

<h2>Booked by:</h2>
<table border=1>
    <tr>
        <!-- <td>User ID</td> -->
        <td>Name</td>
        <td>Email</td>
        <td>Contact Number</td>
        <td>Booking Date</td>
        <td>Quantity</td>
        <td>Amount</td>
    </tr>
    @foreach($users as $user)
        <tr>
            <!-- <td>{{ $user->user_id }}</td> -->
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->contact_number }}</td>
            <td>
                @foreach($user->bookings->where('package_id', $package->package_id) as $booking)
                    {{ $booking->updated_date ?? $booking->created_date }}<br>
                @endforeach
            </td>
            <td>
                @foreach($user->bookings->where('package_id', $package->package_id) as $booking)
                    {{ $booking->quantity }}<br>
                @endforeach
            </td>
            <td>
                @foreach($user->bookings->where('package_id', $package->package_id) as $booking)
                    {{ $booking->total_amount }}<br>
                @endforeach
            </td>
        </tr>
    @endforeach
</table>

<a href="{{ route('admin') }}">Back to Packages</a>

<style>
    .w-5 {
        display: none;
    }
</style>