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
        @include('account.updateForm', ['user' => $user])

    </div>
    <div id="tab-upcoming" class="tab-panel hidden">
        @include('account.upcoming', ['upcoming' => $upcoming])
    </div>
    <div id="tab-past" class="tab-panel hidden">
        @include('account.past', ['past' => $past])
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
    .tabs-container {
        background: #fff;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .tabs {
        display: flex;
        justify-content: space-evenly;
        margin: 0;
        padding: 0;
        list-style: none;
        border-bottom: 2px solid #e0e0e0;
    }

    .tab-btn {
        background: transparent;
        border: none;
        padding: 0.75rem 1.25rem;
        font-size: 1rem;
        color: #555;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        transition: color 0.2s, border-color 0.2s;
    }

    .tab-btn:hover {
        color: #222;
    }

    .tab-btn.active {
        color: #007bff;
        border-color: #007bff;
    }

    .tab-panel.hidden {
        display: none;
    }

    .tab-content {
        padding: 1rem 2rem;
    }

    li {
        list-style: none;
    }
</style>