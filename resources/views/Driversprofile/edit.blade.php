@extends('layouts.log2home')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Edit Driver</h1>

    <form action="{{ route('Driversprofile.update', $driver->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $driver->name) }}" class="border p-2 w-full">
        </div>

        <div class="mb-4">
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username', $driver->username) }}" class="border p-2 w-full">
        </div>

        <div class="mb-4">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $driver->email) }}" class="border p-2 w-full">
        </div>

        <div class="mb-4">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $driver->phone) }}" class="border p-2 w-full">
        </div>

        <div class="mb-4">
            <label>Profile Picture</label>
            <input type="file" name="profile_picture" class="border p-2 w-full">
            @if($driver->profile_picture)
                <img src="{{ asset('storage/' . $driver->profile_picture) }}" class="w-32 h-32 mt-2 rounded-full">
            @endif
        </div>

        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>
@endsection
