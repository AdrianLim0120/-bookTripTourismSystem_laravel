<x-admin-header></x-admin-header>
<h1>Users data</h1>

<table border=1>
    <tr>
        <td>id</td>
        <td>Name</td>
        <td>Email</td>
        <td>Password</td>
        <td>Contact No.</td>
        <td>Booking</td>
    </tr>
    @foreach($users as $user)
        <tr>
            <td>{{$user->user_id}}</td>
            <td>{{$user->name}}</td>
            <td>{{$user->email}}</td>
            <td>{{$user->password}}</td>
            <td>{{$user->contact_number }}</td>
            <td><a href="/booking/{{ $user->user_id }}">View Booking</a></td>
            <!-- <td><a href="/deleteUser/{{ $user->id }}">Delete</a></td>
                                                    <td><a href="/editUser/{{ $user->id }}">Edit</a></td> -->
        </tr>
    @endforeach
</table>

<span>
    {{ $users->links() }}
</span>

<style>
    .w-5 {
        display: none;
    }
</style>