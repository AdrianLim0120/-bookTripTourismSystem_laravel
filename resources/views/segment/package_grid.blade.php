@forelse ($packages as $package)
    <div class="rounded-2xl shadow-lg bg-white hover:shadow-xl transition p-4 flex flex-col">
        <img src="{{ asset($package->photo_path) }}"
                class="w-full h-56 object-cover rounded-xl mb-4">

        <h2 class="text-lg font-semibold mb-2">{{ $package->package_name }}</h2>
        <p class="text-sm text-gray-600 leading-snug line-clamp-3">
            {{ Str::limit($package->description, 120) }}
        </p>

        <div class="mt-auto pt-4 flex items-center justify-between">
            <span class="text-sm text-gray-600">
                {{ date('M d, Y', strtotime($package->date)) }}  <!-- Format date as desired -->
            </span>
            <span class="text-primary font-bold">
                RM {{ number_format($package->price, 2) }}
            </span>
        </div>
    </div>
@empty
    <p class="col-span-full text-center text-gray-500">
        No active packages for now...... Please check back soon!
    </p>
@endforelse

