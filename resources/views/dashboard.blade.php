<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot name>

    <div style="padding: 20px">
        <h3>Welcome!</h3>
        <br>
        <a href="{{ route('medicines.index') }}" style="color: red">Medicines</a>
    </div>
</x-app-layout>