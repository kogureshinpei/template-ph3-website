<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            POSSE MEDIA - 新規投稿
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-8">

                @if (session('draft_saved'))
                    <div class="mb-4 p-3 bg-blue-100 text-blue-700 rounded-md text-sm">
                        {{ session('draft_saved') }}
                    </div>
                @endif

                {{-- 投稿フォーム --}}
                <form method="POST" action="{{ route('posse-media.posts.store') }}" enctype="multipart/form-data">
                    @csrf

                    {{-- タイトル --}}
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                            タイトル <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" name="title"
                               value="{{ old('title', $draft['title'] ?? '') }}"
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('title') border-red-500 @enderror"
                               placeholder="タイトルを入力してください">
                        @error('title')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 本文 --}}
                    <div class="mb-4">
                        <label for="body" class="block text-sm font-medium text-gray-700 mb-1">
                            詳細 <span class="text-red-500">*</span>
                        </label>
                        <textarea id="body" name="body" rows="8"
                                  class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('body') border-red-500 @enderror"
                                  placeholder="本文を入力してください">{{ old('body', $draft['body'] ?? '') }}</textarea>
                        @error('body')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 画像 --}}
                    <div class="mb-6">
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-1">
                            画像（任意）
                        </label>
                        <input type="file" id="image" name="image" accept="image/*"
                               class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 @error('image') border-red-500 @enderror">
                        @error('image')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit"
                                class="bg-indigo-600 text-gray-900 px-6 py-2 rounded-md font-medium hover:bg-indigo-700">
                            投稿する
                        </button>

                        <a href="{{ route('posse-media.index') }}"
                           class="text-gray-500 hover:text-gray-700 text-sm">
                            一覧に戻る
                        </a>
                    </div>
                </form>

                {{-- 下書き保存フォーム --}}
                <form method="POST" action="{{ route('posse-media.posts.draft') }}" class="mt-4">
                    @csrf
                    <input type="hidden" name="title" id="draft_title">
                    <input type="hidden" name="body" id="draft_body">
                    <button type="submit"
                            onclick="syncDraftFields()"
                            class="text-sm text-gray-400 hover:text-gray-600 underline">
                        下書きを保存
                    </button>
                </form>

            </div>
        </div>
    </div>

    <script>
        function syncDraftFields() {
            document.getElementById('draft_title').value = document.getElementById('title').value;
            document.getElementById('draft_body').value = document.getElementById('body').value;
        }
    </script>
</x-app-layout>
