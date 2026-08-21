<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            管理画面｜クイズ作成｜ver.2
        </h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('admin.quizzes.store') }}" class="space-y-4">
            @csrf

            <!-- クイズタイトルのセレクトボックス -->
            <div>
                <label class="block text-sm font-medium text-gray-700">クイズのタイトル</label>
                <select name="quiz_id" class="mt-1 block w-full border rounded p-2">
                    @foreach ($quizzes as $quiz)
                        <option value="{{ $quiz->id }}">{{ $quiz->name }}</option>
                    @endforeach
                </select>
                @error('quiz_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- 設問のテキストインプット -->
            <div>
                <label class="block text-sm font-medium text-gray-700">設問のテキスト</label>
                <input type="text" name="question_text" value="{{ old('question_text') }}" class="mt-1 block w-full border rounded p-2" />
                @error('question_text')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- 選択肢のテキストインプット -->
            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700">選択肢</label>
                <input type="text" name="choice_1" value="{{ old('choice_1') }}" class="mt-1 block w-full border rounded p-2" placeholder="選択肢 1" />
                <input type="text" name="choice_2" value="{{ old('choice_2') }}" class="mt-1 block w-full border rounded p-2" placeholder="選択肢 2" />
                <input type="text" name="choice_3" value="{{ old('choice_3') }}" class="mt-1 block w-full border rounded p-2" placeholder="選択肢 3" />
                @error('choice_1')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- 正解の選択肢を決めるラジオボタン -->
            <div>
                <label class="block text-sm font-medium text-gray-700">正解の選択肢</label>
                <div class="space-x-4">
                    <label>
                        <input type="radio" name="correct_choice" value="1" /> 選択肢 1
                    </label>
                    <label>
                        <input type="radio" name="correct_choice" value="2" /> 選択肢 2
                    </label>
                    <label>
                        <input type="radio" name="correct_choice" value="3" /> 選択肢 3
                    </label>
                </div>
                @error('correct_choice')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- 登録ボタン -->
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
                作成
            </button>
        </form>
    </div>
</x-app-layout>