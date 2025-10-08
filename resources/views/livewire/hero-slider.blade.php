<div class="relative w-full h-[550px] overflow-hidden " x-data="{ interval: null }" x-init="interval = setInterval(() => { $wire.nextSlide() }, 3000)"
    x-on:mouseenter="clearInterval(interval)" x-on:mouseleave="interval = setInterval(() => { $wire.nextSlide() }, 3000)">
    @foreach ($products as $index => $product)
        <div
            class="absolute inset-0 transition-opacity duration-700 
                   {{ $currentSlide === $index ? 'opacity-100' : 'opacity-0' }}">
            {{-- Product Image --}}
            <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->name }}"
                class="w-full h-full object-cover rounded-none">

            {{-- Overlay --}}
            <div
                class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent p-6 flex flex-col justify-end">

                <div class="mb-10">
                    <h2 class="text-3xl font-bold text-white">{{ $product->name }}</h2>
                    <p class="text-gray-200 mt-2 line-clamp-2">
                        {{ $product->short_description ?? 'Check out our latest featured product with amazing features.' }}
                    </p>

                    <div class="flex items-center text-gray-300 text-sm mt-3">
                        <span class="mr-2">Fallen Angels</span> •
                        <span class="mx-2">{{ $product->created_at->format('M d, Y') }}</span> •


                    </div>
                    <div class="flex items-center text-gray-300 text-sm mt-3">

                        <span>{!! Str::markdown($product->description) !!} min read</span>

                    </div>

                    <a href="{{ url('/products/' . ($product->slug ?? $product->id)) }}"
                        class="mt-4 block w-48 text-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg">
                        View Product
                    </a>
                </div>
            </div>

        </div>
    @endforeach

    {{-- Indicators --}}
    <div class="absolute bottom-4 left-6 flex space-x-2 mb-3">
        @foreach ($products as $index => $product)
            <button wire:click="$set('currentSlide', {{ $index }})"
                class="h-2 rounded-full transition-all duration-300 
            {{ $currentSlide === $index ? 'w-6 bg-blue-600' : 'w-2 bg-gray-400' }}">
            </button>
        @endforeach
    </div>



    <!-- Arrow buttons container -->
    <div class="absolute bottom-10 right-10 transform -translate-y-1/2 flex gap-2">
        <!-- Previous -->
        <button wire:click="prevSlide" class="bg-white p-2 rounded shadow hover:bg-gray-100">
            &lt;
        </button>
        <!-- Next -->
        <button wire:click="nextSlide" class="bg-white p-2 rounded shadow hover:bg-gray-100">
            &gt;
        </button>
    </div>
</div>
