<x-admin-header />
<h1>All Packages</h1>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Packages Management</h1>
    <a href="{{ route('packages.create') }}" class="btn btn-success">
        <i class="fas fa-plus"></i> Add New Package
    </a>
</div>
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
            <td>Actions</td>
        </tr>
    </thead>
    <tbody>
        @foreach($packages as $package)
            <tr>
                <td>{{ $package->package_id }}</td>
                <td>{{ $package->package_name }}</td>
                <td>{{ $package->description }}</td>
                <td>{{ number_format($package->price, 2) }}</td>
                <td>{{ $package->bookings_count ?? count($package->bookings) }}</td>
                <td><a href="{{ route('package.bookings', $package->package_id) }}">View Bookings</a></td>
                <td><a href="{{ route('packages.updateForm', $package->package_id) }}"
                        class="btn btn-sm btn-primary">Edit</a>
                </td>
                <td>
                    <form action="{{route('packages.delete', ['id' => $package->package_id])}}" method="get">
                        <button class="btn btn-danger me-1">Delete</button>
                    </form>
                </td>
                <td>
                    <form action="{{route('packages.inactive', ['id' => $package->package_id])}}" method="get">
                        <button class="btn btn-danger me-1">Inactive</button>
                    </form>
                </td>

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