@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        <h1 class="mb-1 text-2xl font-bold">Edit Student</h1>
        <p class="mb-6 text-sm text-gray-500">Update the student details.</p>

        @include('partials.errors')

        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <x-form-input name="name" label="Name" :value="$student->name" />
            <x-form-input name="email" label="Email" type="email" :value="$student->email" />
            <x-form-input name="phone" label="Phone" :value="$student->phone" />
            <x-form-textarea name="address" label="Address" :value="$student->address" />
            <x-form-input name="date_of_birth" label="Date of Birth" type="date" :value="$student->date_of_birth?->format('Y-m-d')" />

            <div class="mt-6 flex flex-col gap-2 sm:flex-row">
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Update Student
                </button>
                <a href="{{ route('students.index') }}" class="rounded-md bg-gray-200 px-4 py-2 text-center text-sm font-medium text-gray-800 hover:bg-gray-300">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection