<x-app-layout>
    <x-slot name="header">
        {{-- <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2> --}}
    </x-slot>

    <div class="py-12">

        <div class="max-w-7xl mx-auto">
            <div class="relative bg-gray-100 rounded-lg overflow-hidden mb-12 p-8 text-center">
                <h1 class="text-4xl font-extrabold text-gray-900 mb-4">Welcome, {{ auth()->user()->name }}！</h1>
                <p class="text-gray-700 text-lg max-w-2xl mx-auto">
                    We offer carefully selected Scandinavian furniture and lifestyle products inspired by Nordic design.
                    Our collection blends simplicity, warmth, and functionality to bring timeless European style into
                    your home.
                </p>
            </div>
            <h2 class="text-3xl font-bold mt-12 mb-4 border-b-2 border-gray-300 pb-2">
                <a href="{{ route('products.index') }}">
                    Shop All Products
                </a>
            </h2>

            {{-- 🔽 ここは max-w-7xl の外 --}}
            <div class="overflow-x-auto">
                <div class="flex gap-4 min-w-max">
                    @foreach ($allProducts as $product)
                        <a href="{{ route('products.show', $product) }}" class="shrink-0">
                            <img src="{{ Storage::url($product->image) }}"
                                class="w-40 h-40 rounded-lg object-cover hover:brightness-90">
                        </a>
                    @endforeach
                </div>
            </div>




            <h2 class="text-3xl font-bold mt-12 mb-4 border-b-2 border-gray-300 pb-2">
                <a href="{{ route('products.category', 'furniture') }}">Furniture</a>
            </h2>
            <div class="flex gap-4 justify-end">
                @foreach ($furnitureProducts as $product)
                    <a href="{{ route('products.show', $product) }}">
                        <img src="{{ Storage::url($product->image) }}"
                            class="w-40 h-40 rounded-lg object-cover hover:brightness-90">
                    </a>
                @endforeach
            </div>

            <h2 class="text-3xl font-bold mt-12 mb-4 border-b-2 border-gray-300 pb-2"><a
                    href="{{ route('products.category', 'lifestyle') }}">Lifestyle
            </h2></a>
            <div class="flex  gap-4">
                @foreach ($lifestyleProducts as $product)
                    <a href="{{ route('products.show', $product) }}"><img src="{{ Storage::url($product->image) }}"
                            class="w-40 h-40 rounded-lg object-cover hover:brightness-90"></a>
                @endforeach
            </div>

        </div>


    </div>

</x-app-layout>
