<x-admin-header></x-admin-header>

<h1 style="text-align: center; margin: 20px 0;">Users Data</h1>

<div style="overflow-x: auto; padding: 0 20px;">
    <table class="user-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Password</th>
                <th>Contact No.</th>
                <th>Booking</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->user_id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->password }}</td>
                    <td>{{ $user->contact_number }}</td>
                    <td><a href="/booking/{{ $user->user_id }}">View Booking</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination">
        {{ $users->links() }}
    </div>
</div>

<style>
    .user-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px auto;
        font-family: Arial, sans-serif;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .user-table th,
    .user-table td {
        padding: 12px 15px;
        border: 1px solid #ddd;
        text-align: center;
    }

    .user-table th {
        background-color: #007BFF;
        color: white;
    }

    .user-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .user-table tr:hover {
        background-color: #f1f1f1;
    }

    .user-table a {
        color: #007BFF;
        text-decoration: none;
    }

    .user-table a:hover {
        text-decoration: underline;
    }

    .pagination {
        text-align: center;
        margin: 20px 0;
    }

    .w-5 {
        display: none;
    }
</style>