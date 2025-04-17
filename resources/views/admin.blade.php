<h1>Booked Packages</h1>
<table border=1>
    <tr>
        <td>Package ID</td>
        <td>Package Name</td>
        <td>Description</td>
        <td>Price</td>
        <td>Number of Bookings</td>
        <td>Actions</td>
    </tr>
    @foreach($bookedPackages as $package)
        <tr>
            <td>{{ $package->package_id }}</td>
            <td>{{ $package->package_name }}</td>
            <td>{{ $package->description }}</td>
            <td>{{ $package->price }}</td>


        </tr>
    @endforeach
</table>

<style>
    .w-5 {
        display: none;
    }
</style>

<h1>All Packages</h1>
<table border="1" style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th>Package ID</th>
            <th>Package Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Number of Bookings</th>
            <td>Actions</td>
            <td>Actions</td>
            <td>Actions</td>
        </tr>
    </thead>
    <tbody>
        @foreach($bookedPackages as $package)
            <tr>
                <td>{{ $package->package_id }}</td>
                <td>{{ $package->package_name }}</td>
                <td>{{ $package->description }}</td>
                <td>{{ number_format($package->price, 2) }}</td>
                <td>{{ $package->bookings_count ?? count($package->bookings) }}</td>
                <td><a href="{{ route('package.bookings', $package->package_id) }}">View Bookings</a></td>
            </tr>
        @endforeach
    </tbody>
</table>

<style>
    .w-5 {
        display: none;
    }

    table {
        margin-top: 20px;
    }

    th,
    td {
        padding: 8px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #f2f2f2;
    }

    tr:hover {
        background-color: #f5f5f5;
    }
</style>