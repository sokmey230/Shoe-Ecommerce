@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-20">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-black tracking-widest text-[#00d4d4]">SNEAKPEAK</h1>
            <p class="text-gray-500 mt-2 text-sm">Create your account to get started.</p>
        </div>

        <div class="bg-[#111] border border-gray-800 rounded-2xl p-8">
            <h2 class="text-2xl font-bold text-white mb-6">Create Account</h2>

            @if($errors->any())
                <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-3 rounded-lg mb-6 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full bg-[#1a1a1a] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-[#00d4d4] transition"
                        placeholder="Enter your full name">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full bg-[#1a1a1a] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-[#00d4d4] transition"
                        placeholder="Enter your email">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Password</label>
                    <input type="password" name="password" required
                        class="w-full bg-[#1a1a1a] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-[#00d4d4] transition"
                        placeholder="Create a password">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full bg-[#1a1a1a] border border-gray-700 text-white rounded-lg px-4 py-3 focus:outline-none focus:border-[#00d4d4] transition"
                        placeholder="Confirm your password">
                </div>
                <button type="submit"
                    class="w-full bg-[#00d4d4] text-black py-3 rounded-lg font-bold hover:opacity-90 transition">
                    CREATE ACCOUNT
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Already have an account?
                <a href="{{ route('login') }}" class="text-[#00d4d4] font-semibold hover:underline">Sign In</a>
            </p>
        </div>
    </div>
</div>
@endsection