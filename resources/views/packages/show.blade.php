<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f7f7f7;
    }

    img {
        max-height: 450px;
        height: auto;
        border-radius: 5%;
    }

    .left, .right {
        padding: 10px;
    }

    .left {
        float:left;
        width: 40%;
    }

    .right {
        float:right;
        width: 55%;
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
        background-color: #4CAF50; /* Green */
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
<x-user-header />

<div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg mt-10 p-6
            flex flex-col lg:flex-row lg:gap-10" style="padding: 20px;">

    <div class="left">
        <img src="{{ asset($package->photo_path) }}" 
              class="w-full object-cover rounded-xl shadow-md">
    </div>

    <div class="right">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <h1 class="text-3xl font-bold mb-2">{{ $package->package_name }}</h1>

        <p>{{ $package->description }}</p>

        <h2>{{date('M d, Y', strtotime($package->date))}}</h2>

        <h2> RM {{ number_format($package->price, 2) }}</h2>

        <form action="{{ route('bookings.store') }}" method="POST"
              class="flex flex-col sm:flex-row sm:items-end gap-4">
            @csrf
            <input type="hidden" name="package_id" value="{{ $package->id }}">

            <div style="display:flex; margin-top: 80px;" >
                <h2>Quantity: </h2>
                    <input  type="number"
                            name="quantity"
                            min="1" max="99"
                            value="1"
                            >
            </div>

            <button type="submit">
                Book Now !
            </button>
        </form>
    </div>
</div>
