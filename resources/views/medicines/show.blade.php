<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Medicine Details
        </h2>
    </x-slot>

    <div style="padding: 20px">

        <p><strong>Medicine Name:</strong> {{ $medicine->medicine_name }}</p>
        <p><strong>Generic Name:</strong> {{ $medicine->generic_name }}</p>
        <p><strong>Category:</strong> {{ $medicine->category }}</p>
        <p><strong>Quantity:</strong> {{ $medicine->quantity }}</p>
        <p><strong>Expiration Date:</strong> {{ $medicine->expiration_date }}</p>
        <p><strong>Price:</strong> ₱{{ $medicine->price }}</p>
        <p><strong>Status:</strong> {{ $medicine->status }}</p>

        <br>
        <a href="{{ route('medicines.edit', $medicine) }}">Edit</a> |
        <a href="{{ route('medicines.index') }}">Back</a>

    </div>
</x-app-layout>