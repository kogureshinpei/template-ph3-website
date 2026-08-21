<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            管理者一覧
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-gray-600 font-medium">ID</th>
                            <th class="px-6 py-3 text-gray-600 font-medium">名前</th>
                            <th class="px-6 py-3 text-gray-600 font-medium">メールアドレス</th>
                            <th class="px-6 py-3 text-gray-600 font-medium">登録日</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($admins as $admin)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-500">{{ $admin->id }}</td>
                                <td class="px-6 py-4 text-gray-800 font-medium">{{ $admin->name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $admin->email }}</td>
                                <td class="px-6 py-4 text-gray-400">{{ $admin->created_at->format('Y/m/d') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-400">
                                    管理者が登録されていません。
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
