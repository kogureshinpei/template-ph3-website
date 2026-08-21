<x-app-layout>
    <h1 class="text-xl font-bold mb-4">クイズ編集</h1>

    <form method="POST" action="{{ route('quizzes.update', $quiz) }}">
        @csrf
        @method('PUT')

        <input
            type="text"
            name="name"
            value="{{ old('name', $quiz->name) }}"
            class="border p-2 w-full mb-4"
        >

        <button class="bg-blue-500 text-white px-4 py-2">
            更新
        </button>
    </form>
</x-app-layout>