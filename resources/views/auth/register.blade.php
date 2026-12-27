@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="mb-1 text-2xl font-bold">Register</h1>
        <p class="mb-6 text-sm text-gray-500">Create an account to get started.</p>

        @include('partials.errors')

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <x-form-input name="name" label="Name" />
            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />
            <x-form-input name="password_confirmation" label="Confirm Password" type="password" />

            <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Register
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:underline">Login</a>
        </p>
    </div>
@endsection