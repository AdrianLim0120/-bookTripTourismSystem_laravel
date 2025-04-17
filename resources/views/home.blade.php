<style>
/* General styles */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f7f7f7;
}

h1, p {
    text-align: center;
    margin-bottom: 20px;
}

/* Grid container with bigger cards */
section.grid {
    display: grid;
    gap: 20px;
    grid-template-columns: repeat(3, 1fr); /* Default 3 items per row */
    margin: 20px;
    padding: 20px;
}

/* For smaller screens - 1 card per row */
@media (max-width: 640px) {
    section.grid {
        grid-template-columns: 1fr; /* 1 item per row on smaller screens */
    }
}

/* For medium screens - 2 cards per row */
@media (min-width: 641px) and (max-width: 1024px) {
    section.grid {
        grid-template-columns: repeat(2, 1fr); /* 2 items per row on medium screens */
    }
}

/* Card style */
section.grid > div {
    position: relative;
    background-color: white;
    border-radius: 15px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: transform 0.3s ease-in-out;
    height: 380px; 
}

section.grid > div:hover {
    transform: translateY(-5px);  
    box-shadow: 0 8px 10px rgba(0, 0, 0, 0.15);
}

section.grid > div img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 15px 15px 0 0;
}

h2 {
    font-size: 1.25rem;
    font-weight: bold;
    text-align: center;
    padding: 15px 10px;
}

p {
    font-size: 0.875rem;
    color: #333;
    padding: 0 15px;
    text-align: center;
}

section.grid > div .mt-auto {
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

section.grid > div .mt-auto span {
    font-size: 1.25rem;
    color: #2b2b2b;
    font-weight: bold;
}

section.grid > div .mt-auto a {
    display: inline-block;
    padding: 8px 12px;
    background-color: #00aaff;
    color: white;
    font-size: 0.875rem;
    border-radius: 8px;
    text-decoration: none;
    transition: background-color 0.3s;
}

section.grid > div .mt-auto a:hover {
    background-color: #0077cc;
}

</style>
<x-user-header />
<h1>Welcome to BookTrip.com</h1>

<p>BookTrip.com is your one-stop solution for all your travel needs. Whether you're looking for flights, hotels, or vacation packages, we've got you covered.</p>

<!-- seacrh bar -->



<section class="grid gap-8 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" style="margin:20px; padding:20px;">

    @forelse ($packages as $package)
        <div class="rounded-2xl shadow-lg bg-white hover:shadow-xl transition p-4 flex flex-col">
            {{-- cover photo --}}
            <img src="{{ asset($package->photo_path) }}"
                 alt="{{ $package->package_name }}"
                 class="w-full h-56 object-cover rounded-xl mb-4">

            {{-- name + short description --}}
            <h2 class="text-lg font-semibold mb-2">{{ $package->package_name }}</h2>
            <p class="text-sm text-gray-600 leading-snug line-clamp-3">
                {{ Str::limit($package->description, 120) }}
            </p>

            {{-- price and action --}}
            <div class="mt-auto pt-4 flex items-center justify-between">
                <span class="text-primary font-bold">
                    RM {{ number_format($package->price, 2) }}
                </span>
            </div>
        </div>

    @empty
        <p class="col-span-full text-center text-gray-500">
            No active packages for now&hellip; please check back soon!
        </p>
    @endforelse

</section>
