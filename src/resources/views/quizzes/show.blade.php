<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $quiz->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @foreach ($quiz->questions as $index => $question)
                <div class="bg-white shadow sm:rounded-lg p-6">
                    <p class="font-bold mb-4">
                        Q{{ $index + 1 }}. {{ $question->text }}
                    </p>

                    <ul class="space-y-2">
                        @foreach ($question->choices as $choice)
                            <li>
                                <button
                                    class="choice-btn px-4 py-2 border rounded w-full text-left"
                                    data-correct="{{ $choice->is_correct ? '1' : '0' }}"
                                >
                                    {{ $choice->text }}
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <p class="mt-4 result text-sm font-bold"></p>
                </div>
            @endforeach

        </div>
    </div>

    {{-- 正誤判定のJS（雑でもOK） --}}
    <script>
        document.querySelectorAll('.choice-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const isCorrect = btn.dataset.correct === '1';
                const card = btn.closest('.bg-white');
                const result = card.querySelector('.result');
                result.textContent = isCorrect ? '✅ 正解！' : '❌ 不正解…';
            });
        });
    </script>
</x-app-layout>