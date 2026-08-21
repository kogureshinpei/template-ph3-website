<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            クイズ一覧
        </h2>
    </x-slot>

    <div class="py-12">
        @if (session('status'))
            <div class="mb-4 text-green-600">
                {{ session('status') }}
            </div>
        @endif
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <ul class="list-disc pl-5 space-y-2">
                        @foreach ($quizzes as $quiz)
                            <li class="flex gap-4 items-center">
                                <a class="text-blue-600 underline" href="{{ route('quizzes.show', $quiz) }}">
                                    {{ $quiz->name }}
                                </a>
                                <span class="text-gray-500">（/quizzes/{{ $quiz->id }}）</span>
                                {{-- 管理者機能を追加したため不要になりました --}}
                                {{-- <a href="{{ route('quizzes.edit', $quiz) }}"class="text-blue-600 underline">
                                    編集
                                </a>1729pe
                                
                                <form method="POST" action="{{ route('quizzes.destroy', $quiz) }}" onsubmit="return confirm('本当に削除しますか？');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">
                                        削除
                                    </button>
                                </form> --}}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @if (session('message'))
            <div class="bg-green-100 text-green-800 p-2 mb-4">
                {{ session('message') }}
            </div>
        @endif
    </div>
</x-app-layout>