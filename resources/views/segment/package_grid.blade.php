@forelse ($packages as $package)
    <a href="{{ route('packages.show', $package->package_id) }}" 
        class="rounded-2xl shadow-lg bg-white hover:shadow-xl transition p-4 flex flex-col" data-package-id="{{ $package->package_id }}">
        <img src="{{ asset($package->photo_path) }}"
                class="w-full h-56 object-cover rounded-xl mb-4">

        <h1 class="text-lg font-semibold mb-2">{{ $package->package_name }}</h1>

        <div class="mt-auto pt-4 flex items-center justify-between">
            <span class="text-sm text-gray-600">
                {{ date('M d, Y', strtotime($package->date)) }}  <!-- Format date as desired -->
            </span>
            <span class="text-primary font-bold">
                RM {{ number_format($package->price, 2) }}
            </span>
        </div>
    </a>
@empty
    <p class="col-span-full text-center text-gray-500">
        No active packages for now...... Please check back soon!
    </p>
@endforelse

