<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            管理画面｜クイズ一覧
        </h2>
    </x-slot>

    @if (session('message'))
        <div class="p-4 mx-6 mt-4 bg-green-100 text-green-800 rounded">
            {{ session('message') }}
        </div>
    @endif

    <div class="p-6">
        <div class="mb-4">
            <a href="{{ route('admin.quizzes.create') }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded">
                新規作成
            </a>
        </div>
        <table class="w-full border">
            <thead>
                <tr>
                    <th class="border p-2">ID</th>
                    <th class="border p-2">タイトル</th>
                    <th class="border p-2">操作</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($quizzes as $quiz)
                    <tr>
                        <td class="border p-2">{{ $quiz->id }}</td>
                        <td class="border p-2">
                            {{ $quiz->name }}
                            @if ($quiz->trashed())
                                <span class="ml-2 text-sm text-gray-500">（削除済み）</span>
                            @endif
                        </td>
                        <td class="border p-2">
                            @if ($quiz->trashed())
                                <span class="text-gray-400">編集不可</span>
                            @else
                                <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="text-blue-500">
                                    編集
                                </a>
                                <form action="{{ route('admin.quizzes.destroy', $quiz) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500">削除</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $quizzes->links() }}
        </div>
    </div>
</x-app-layout>