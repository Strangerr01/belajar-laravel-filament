<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <!-- Menampilkan nama user yang login sesuai modul -->
                <h1 class="text-2xl font-bold">
                    Welcome, {{ Auth::user()->name }}
                </h1>
                <!-- Menampilkan role user yang login sesuai modul -->
                <p class="mt-3">
                    Role: <span class="font-semibold text-indigo-600">{{ ucfirst(Auth::user()->role) }}</span>
                </p>
            </div>
        </div>
    </div>
</x-app-layout>