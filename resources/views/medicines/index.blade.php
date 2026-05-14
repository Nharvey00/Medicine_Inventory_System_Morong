<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray leading-tight">
            Medicine Inventory
        </h2>
    </x-slot>

    <div style="padding:20px">
        @if(session('success'))
            <p style="color: green">{{ session('success') }}</p>
        @endif

        <a href="{{route('medicines.create')}}">Add medicine</a>
        <a href="/export-excel">Export Excel</a>

        <br><br>


        <form method="GET" action="{{route('medicines.index')}}">
            Search:
            <input type="text" name="search" value="{{request('search')}}" placeholder="Name, generic, category">
            
            Category:
            <select name="category">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{$category}}" {{ request('category') == $category ? 'selected' : ''}}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>

            Status:
            <select name="status">
                <option value="">All status</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>

            Expiration Date:
            <input type="date" name="expiration_date" value="{{ request('expiry') }}">

            <button type="submit">Filter</button>
            <a href="{{route('medicines.index')}}">Reset</a>
        </form>

        <br>

        <table border="1" cellpadding="8" width="100%">
            <tr>
                <th>#</th>
                <th>Medicine Name</th>
                <th>Generic Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Expiration Date</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            @foreach($medicines as $medicine)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $medicine->medicine_name }}</td>
                <td>{{ $medicine->generic_name }}</td>
                <td>{{ $medicine->category }}</td>
                <td>{{ $medicine->quantity }}</td>
                <td>{{ $medicine->expiration_date }}</td>
                <td>₱{{ $medicine->price }}</td>
                <td>{{ $medicine->status }}</td>
                <td>
                    <a href="{{ route('medicines.show', $medicine) }}">View</a>
                    <a href="{{ route('medicines.edit', $medicine) }}">Edit</a>
                    <form action="{{ route('medicines.destroy', $medicine) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>

    </div>
</x-app-layout>