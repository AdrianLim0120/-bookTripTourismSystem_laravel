<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f7f7f7;
    }
</style>
<x-user-header />

<div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg mt-10 p-6
            flex flex-col lg:flex-row lg:gap-10">

    {{-- LEFT  ––  Image --}}
    <div class="lg:w-1/2">
        <img  src="{{ asset($package->photo_path) }}"
              alt="{{ $package->package_name }}"
              class="w-full h-[450px] object-cover rounded-xl shadow-md">
    </div>

    {{-- RIGHT  ––  Details & booking form --}}
    <div class="lg:w-1/2 flex flex-col mt-6 lg:mt-0">

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <h1 class="text-3xl font-bold mb-2">{{ $package->package_name }}</h1>

        <p class="text-gray-500 mb-4">
            {{ \Carbon\Carbon::parse($package->date)->format('M d, Y') }}
        </p>

        <p class="text-lg leading-relaxed mb-6">
            {{ $package->description }}
        </p>

        <div class="text-3xl font-bold text-primary mb-8">
            RM {{ number_format($package->price, 2) }}
        </div>

        <form action="{{ route('bookings.store') }}" method="POST"
              class="flex flex-col sm:flex-row sm:items-end gap-4">
            @csrf
            <input type="hidden" name="package_id" value="{{ $package->id }}">

            <label class="flex flex-col text-sm font-medium">
                Quantity
                <input  type="number"
                        name="quantity"
                        min="1" max="99"
                        value="1"
                        class="border border-gray-300 rounded-lg px-4 py-2 w-28 mt-1 focus:ring focus:ring-blue-300">
            </label>

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold
                           px-6 py-3 rounded-lg shadow transition">
                Book Now !
            </button>
        </form>
    </div>
</div>
