<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                POSSE MEDIA - 投稿詳細
            </h2>
            <a href="{{ route('posse-media.index') }}"
               class="text-gray-500 hover:text-gray-700 text-sm">
                一覧に戻る
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            {{-- 投稿本体 --}}
            <div class="bg-white shadow rounded-lg overflow-hidden mb-8">
                @if ($post->image_path)
                    <img src="{{ Storage::url($post->image_path) }}"
                         alt="{{ $post->title }}"
                         class="w-full h-64 object-cover">
                @endif
                <div class="p-6">
                    <h1 class="text-2xl font-bold text-gray-800 mb-3">{{ $post->title }}</h1>
                    <div class="flex items-center justify-between text-sm text-gray-400 mb-4">
                        <span>{{ $post->user->name }}</span>
                        <span>{{ $post->created_at->format('Y/m/d H:i') }}</span>
                    </div>
                    <p class="text-gray-700 whitespace-pre-line leading-relaxed">{{ $post->body }}</p>

                    @if (auth()->id() == $post->user_id)
                        <div class="mt-6 flex items-center gap-4">
                            <a href="{{ route('posse-media.posts.edit', $post) }}"
                               class="bg-indigo-600 text-gray-900 text-sm px-4 py-2 rounded hover:bg-indigo-700">
                                編集
                            </a>
                            <form method="POST" action="{{ route('posse-media.posts.destroy', $post) }}"
                                  onsubmit="return confirm('この投稿を削除しますか？')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-500 text-gray-900 text-sm px-4 py-2 rounded hover:bg-red-600">
                                    削除
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            {{-- コメント一覧 --}}
            <div class="mb-6">
                <h2 class="text-lg font-bold text-gray-700 mb-4">コメント（{{ $post->comments->count() }}件）</h2>

                @forelse ($post->comments as $comment)
                    <div class="bg-white shadow rounded-lg p-4 mb-3" x-data="{ editing: false }">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700">{{ $comment->user->name }}</span>
                            <span class="text-xs text-gray-400">{{ $comment->created_at->format('Y/m/d H:i') }}</span>
                        </div>

                        {{-- 通常表示 --}}
                        <p class="text-gray-700 text-sm whitespace-pre-line" x-show="!editing">{{ $comment->body }}</p>

                        {{-- 編集フォーム --}}
                        <form method="POST" action="{{ route('posse-media.comments.update', $comment) }}"
                              x-show="editing" style="display:none;">
                            @csrf
                            @method('PUT')
                            <textarea name="body" rows="3"
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ $comment->body }}</textarea>
                            <div class="mt-2 flex gap-2">
                                <button type="submit"
                                        class="bg-indigo-600 text-gray-900 text-xs px-3 py-1 rounded hover:bg-indigo-700">
                                    更新
                                </button>
                                <button type="button" @click="editing = false"
                                        class="text-gray-500 text-xs px-3 py-1 rounded border hover:bg-gray-50">
                                    キャンセル
                                </button>
                            </div>
                        </form>

                        {{-- 自分のコメントのみ編集・削除 --}}
                        @if (auth()->id() == $comment->user_id)
                            <div class="mt-2 flex gap-3" x-show="!editing">
                                <button @click="editing = true"
                                        class="text-indigo-500 text-xs hover:underline">
                                    編集
                                </button>
                                <form method="POST" action="{{ route('posse-media.comments.destroy', $comment) }}"
                                      onsubmit="return confirm('このコメントを削除しますか？')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 text-xs hover:underline">
                                        削除
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-400 text-sm">まだコメントがありません。</p>
                @endforelse
            </div>

            {{-- コメント投稿フォーム --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-base font-bold text-gray-700 mb-3">コメントを投稿</h3>
                <form method="POST" action="{{ route('posse-media.comments.store', $post) }}">
                    @csrf
                    <textarea name="body" rows="4" placeholder="コメントを入力..."
                              class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('body') border-red-500 @enderror">{{ old('body') }}</textarea>
                    @error('body')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    <div class="mt-3 flex justify-end">
                        <button type="submit"
                                class="bg-indigo-600 text-gray-900 text-sm px-5 py-2 rounded hover:bg-indigo-700">
                            投稿する
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
