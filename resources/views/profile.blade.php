<x-user-header />

<div style="display:flex;">
    <ul id="tabs" style="display:flex; width=100%;">
        <li><button data-tab="tab-profile" class="tab-btn active">Profile</button></li>
        <li><button data-tab="tab-upcoming" class="tab-btn">Upcoming Bookings</button></li>
        <li><button data-tab="tab-past" class="tab-btn">Past Bookings</button></li>
    </ul>
</div>

<div style="padding:10px 50px; ">
    <div id="tab-profile" class="tab-panel">
        <h2>User Profile</h2>
        @include('account.updateForm', ['user' => $user])
        
    </div>
    <div id="tab-upcoming" class="tab-panel hidden">
        <h2>Upcoming Bookings</h2>
        @include('account.upcoming',['bookings' => $bookings])
    </div>
    <div id="tab-past" class="tab-panel hidden">
        <h2>Past Bookings</h2>
        <p>Past bookings content goes here...</p>a
    </div>
</div>

<script>
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
            document.getElementById(btn.dataset.tab).classList.remove('hidden');
        });
    });
</script>

<style>
    .tab-panel.hidden {
        display: none;
    }

    .tab-btn.active {
        background-color: #007bff;
        color: white;
    }

    li {
        list-style: none;
    }
</style>