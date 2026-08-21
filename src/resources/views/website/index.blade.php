{{-- week34 website index page
---------------------------- --}}
<x-app-layout :title="'POSSE website'">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            POSSE website
        </h2>
    </x-slot>
    <div class="py-8">
        <p class="mt-3 text-gray-600">ここが /website のトップページです</p>

        <div class="mt-6 flex gap-3">
            <a href="{{ url('/users') }}" class="px-4 py-2 rounded bg-indigo-600 text-red">
                ユーザー一覧へ
            </a>
            <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded border">
                Dashboard
            </a>
        </div>
    </div>
</x-app-layout>