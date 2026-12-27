@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="mb-1 text-2xl font-bold">Login</h1>
        <p class="mb-6 text-sm text-gray-500">Sign in to manage courses and students.</p>

        @include('partials.errors')

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />

            <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Login
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            No account?
            <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:underline">Create an account</a>
        </p>
    </div>
@endsection