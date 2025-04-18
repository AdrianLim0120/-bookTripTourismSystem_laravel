<x-user-header />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        $('#searchInput').on('keyup', function () {
            let query = $(this).val();

            if (query.length >= 1) {
                $.ajax({
                    url: "{{ route('packages.search') }}",
                    type: "GET",
                    data: {
                        query: query,
                    },
                    success: function (data) {
                        $('#packageGrid').html(data);

                    }
                });
            } else {
                $.ajax({
                    url: "{{ route('packages.search') }}",
                    type: "GET",
                    success: function (data) {
                        $('#packageGrid').html(data);
                    }
                });
            }
        });
    });
</script>

<style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f7f7f7;
        margin: 0% ;
    }

    h1,
    p {
        text-align: center;
        margin-bottom: 20px;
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

    #packageGrid {
        display: grid;
        gap: 20px;
        grid-template-columns: repeat(3, 1fr);
        margin: 20px;
        padding: 20px;
    }

    /* For smaller screens - 1 card per row */
    @media (max-width: 640px) {
        #packageGrid {
            grid-template-columns: 1fr;
        }
    }

    /* For medium screens - 2 cards per row */
    @media (min-width: 641px) and (max-width: 1024px) {
        #packageGrid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* Card style */
    #packageGrid>a {
        position: relative;
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease-in-out;
        height: 330px;
    }

    #packageGrid a,
    #packageGrid a:visited,
    #packageGrid a:hover,
    #packageGrid a:focus {
        text-decoration: none;
        color: inherit;
    }


    section.grid>a:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 10px rgba(0, 0, 0, 0.15);
    }

    section.grid>a img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 15px 15px 0 0;
    }

    section.grid>a .mt-auto {
        padding: 10px 80px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    section.grid>a .mt-auto span {
        font-size: 1.25rem;
        color: #2b2b2b;
        font-weight: bold;
    }

    section.grid>a .mt-auto a {
        display: inline-block;
        padding: 8px 12px;
        background-color: #00aaff;
        color: white;
        font-size: 0.875rem;
        border-radius: 8px;
        text-decoration: none;
        transition: background-color 0.3s;
    }

    section.grid>a .mt-auto a:hover {
        background-color: #0077cc;
    }
</style>
<html lang="en">

<body>
    <h1>Welcome to BookTrip.com</h1>

    <p>BookTrip.com is your one-stop solution for all your travel needs. Whether you're looking for flights, hotels, or
        vacation packages, we've got you covered.</p>

    <div class="search-container" style="text-align: center; margin-bottom: 20px;">
        <input type="text" id="searchInput" class="search-input" placeholder="Search for packages..."
            style="padding: 10px; width: 300px; border-radius: 5px; border: 1px solid #ccc;">
    </div>

    <section id="packageGrid" class="grid gap-8 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
        style="margin:20px; padding:20px;">
        @forelse ($packages as $package)
            <a href="{{ route('packages.show', $package->package_id) }}"
                class="rounded-2xl shadow-lg bg-white hover:shadow-xl transition p-4 flex flex-col"
                data-package-id="{{ $package->package_id }}">
                <img src="{{ asset($package->photo_path) }}" class="w-full h-56 object-cover rounded-xl mb-4">
                <h1 class="text-lg font-semibold mb-2">{{ $package->package_name }}</h1>

                <div class="mt-auto pt-4 flex items-center justify-between">
                    <span class="text-sm text-gray-600">
                        {{ date('M d, Y', strtotime($package->date)) }} <!-- Format date as desired -->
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
    </section>
</body>

</html>