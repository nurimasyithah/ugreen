<!-- filepath: c:\Users\LENOVO\Documents\semester 7\ugreen\Project-ugreen\resources\views\test.blade.php -->
@extends('layouts.app')

@section('title', 'Test Tailwind')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-4xl font-bold text-blue-600 mb-6">Test Tailwind CSS v3</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-3">Card 1</h2>
            <p class="text-gray-600">Testing responsive grid dan shadow.</p>
        </div>
        <div class="bg-blue-500 text-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-3">Card 2</h2>
            <p>Testing colors dan typography.</p>
        </div>
        <div class="bg-green-500 text-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-3">Card 3</h2>
            <p>Testing utilities classes.</p>
        </div>
    </div>
    
    <button class="mt-6 bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg transition duration-200">
        Test Button
    </button>
</div>
@endsection