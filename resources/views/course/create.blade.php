@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        <h1 class="mb-1 text-2xl font-bold">Create Course</h1>
        <p class="mb-6 text-sm text-gray-500">Add a new course to the institute.</p>

        @include('partials.errors')

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            <x-form-input name="name" label="Name" />
            <x-form-textarea name="description" label="Description" />
            <x-form-input name="duration" label="Duration (weeks)" type="number" />
            <x-form-input name="fee" label="Fee" type="number" step="0.01" />
            <x-form-select
                name="difficulty"
                label="Difficulty"
                :options="['Easy', 'Medium', 'Hard']"
                placeholder="-- Select --"
            />

            <div class="mb-6">
                <input type="hidden" name="is_active" value="0">
                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        class="h-4 w-4 rounded border-gray-300"
                        {{ old('is_active', true) ? 'checked' : '' }}
                    >
                    Active
                </label>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Create Course
                </button>
                <a href="{{ route('courses.index') }}" class="rounded-md bg-gray-200 px-4 py-2 text-center text-sm font-medium text-gray-800 hover:bg-gray-300">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection