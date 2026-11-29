@extends('layouts.app')

@section('title', 'Objektid')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Objektid</h1>
        <a href="{{ route('projects.create') }}" class="px-4 py-2 rounded bg-gray-900 text-white font-semibold">+ Lisa uus objekt</a>
    </div>

    <p class="text-gray-600">Siia tulevad käimasolevad ja lõpetatud objektid.</p>
@endsection
