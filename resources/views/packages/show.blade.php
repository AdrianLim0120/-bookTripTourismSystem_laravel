<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f7f7f7;
    }

    img {
        height: 400px;
        border-radius: 5%;
    }

    .left,
    .right {
        padding: 10px;
    }

    .left {
        float: left;
        width: 30%;
    }

    .right {
        float: right;
        width: 60%;
    }

    input {
        width: 50px;
        height: 30px;
        border-radius: 5%;
        border: 1px solid #ccc;
        padding: 5px;
        margin-left: 10px;
        margin-top: 18px;
    }

    button {
        background-color: #4CAF50;
        /* Green */
        border: none;
        color: white;
        padding: 10px 20px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        margin-top: 10px;
        cursor: pointer;
        border-radius: 5%;
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. raw numeric value (no formatting, so JS can multiply)
        const price = parseFloat(@json($package->price));

        // 2. grab the elements (they exist now)
        const qtyInput = document.getElementById('qtyInput');
        const totalText = document.getElementById('totalAmount');

        // 3. helper to refresh the total
        function updateTotal() {
            const qty = parseInt(qtyInput.value, 10) || 0;
            const total = (price * qty).toFixed(2);
            totalText.innerHTML = `Total&nbsp;Amount&nbsp;:&nbsp;RM&nbsp;${total}`;
        }

        // 4. initialise + keep updating
        updateTotal();
        qtyInput.addEventListener('input', updateTotal);
    });

    function promptLogin() {
        if (confirm('You are not logged in. You will be redirected to the login page.')) {
            window.location.href = '{{ route('login') }}';
        }
    }
</script>
<x-user-header />
<div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg mt-10 p-6
            flex flex-col lg:flex-row lg:gap-10" style="padding: 20px;">

    <div class="left">
        <img src="{{ asset($package->photo_path) }}" class="w-full object-cover rounded-xl shadow-md">
    </div>

    <div class="right">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <h1 class="text-3xl font-bold mb-2">{{ $package->package_name }}</h1>

        <p>{{ $package->description }}</p>

        <h2>Date: {{date('M d, Y', strtotime($package->date))}}</h2>

        <h2>Price: RM {{ number_format($package->price, 2) }}</h2>

        <form action="{{ route('bookings.store') }}" method="POST" class="flex flex-col sm:flex-row sm:items-end gap-4">
            @csrf
            <input type="hidden" name="package_id" value="{{ $package->package_id }}">

            <div style="display:flex; margin-top: 40px;">
                <h2>Quantity: </h2>
                <input id="qtyInput" type="number" name="quantity" min="1" max="99" value="1">
            </div>
            <div>
                <h2 id="totalAmount" name="totalAmount" style="display:flex; margin-top: 0px;">
                    Total Amount&nbsp;:&nbsp;RM&nbsp;{{ number_format($package->price, 2) }}
                </h2>
            </div>
            <button type="submit">
                Book Now !
            </button>
        </form>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@php
    $successBooking = session('successBooking');
@endphp

@isset($successBooking)
    <script>
        Swal.fire({
            icon:  @json($successBooking['type']),   // success / error
            title: @json($successBooking['message']),
            confirmButtonColor: '#3085d6'
        });
    </script>
@endisset

@php
    $successUpdate = session('successUpdate');
@endphp

@isset($successUpdate)
    <script>
        Swal.fire({
            icon:  @json($successUpdate['type']),   // success / error
            title: @json($successUpdate['message']),
            confirmButtonColor: '#3085d6'
        });
    </script>
@endisset
