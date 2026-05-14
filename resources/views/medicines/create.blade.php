<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Medicine
        </h2>
    </x-slot>

    <div style="padding: 20px">

        @if($errors->any())
            @foreach($errors->all() as $error)
                <p style="color: red">{{ $error }}</p>
            @endforeach
        @endif

        <form action="{{ route('medicines.store') }}" method="POST">
            @csrf

            Medicine Name:
            <input type="text" name="medicine_name" value="{{ old('medicine_name') }}"><br><br>

            Generic Name:
            <input type="text" name="generic_name" value="{{ old('generic_name') }}"><br><br>

            Category:
            <input type="text" name="category" value="{{ old('category') }}"><br><br>

            Quantity:
            <input type="number" name="quantity" value="{{ old('quantity') }}" min="0"><br><br>

            Expiration Date:
            <input type="date" name="expiration_date" value="{{ old('expiration_date') }}"><br><br>

            Price:
            <input type="number" step="0.01" name="price" value="{{ old('price') }}" min="0"><br><br>

            Status:
            <select name="status">
                <option value="">-- Select Status --</option>
                <option value="Available"   {{ old('status') == 'Available'   ? 'selected' : '' }}>Available</option>
                <option value="Low Stock"   {{ old('status') == 'Low Stock'   ? 'selected' : '' }}>Low Stock</option>
                <option value="Out of Stock" {{ old('status') == 'Out of Stock' ? 'selected' : '' }}>Out of Stock</option>
                <option value="Expired"     {{ old('status') == 'Expired'     ? 'selected' : '' }}>Expired</option>
            </select><br><br>

            <button type="submit">Save</button>
            <a href="{{ route('medicines.index') }}">Cancel</a>
        </form>

    </div>
</x-app-layout>