<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            管理者ダッシュボード
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex gap-4">
                    <a href="{{ route('admin.admins.index') }}"
                       class="bg-indigo-600 text-gray-900 px-4 py-2 rounded hover:bg-indigo-700 text-sm">
                        管理者一覧
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       class="bg-gray-600 text-gray-900 px-4 py-2 rounded hover:bg-gray-700 text-sm">
                        ユーザー管理
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>