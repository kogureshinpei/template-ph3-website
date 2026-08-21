<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                POSSE MEDIA - 投稿一覧
            </h2>
            <a href="{{ route('posse-media.posts.create') }}"
               class="bg-indigo-600 text-gray-900 px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700">
                新規投稿
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            @if ($posts->isNotEmpty())
                <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem;">
                    @foreach ($posts as $post)
                        <div style="background: white; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); overflow: hidden; height: 400px; display: flex; flex-direction: column;">
                            {{-- タイトル --}}
                            <div style="padding: 12px 12px 8px;">
                                <h3 style="font-size: 0.875rem; font-weight: bold; color: #1f2937; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">{{ $post->title }}</h3>
                            </div>

                            {{-- 画像エリア --}}
                            <div style="height: 160px; flex-shrink: 0; background-color: #e5e7eb;">
                                @if ($post->image_path)
                                    <img src="{{ Storage::url($post->image_path) }}"
                                         alt="{{ $post->title }}"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; padding: 1rem;">
                                        <span style="color: #111827; font-size: 0.875rem; font-weight: bold; text-align: center; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">{{ $post->title }}</span>
                                    </div>
                                @endif
                            </div>

                            {{-- 作成者名 --}}
                            <div style="padding: 8px 12px 4px; font-size: 0.75rem; color: #6b7280;">
                                {{ $post->user->name }}
                            </div>

                            {{-- 本文 --}}
                            <div style="padding: 0 12px; flex: 1; overflow: hidden;">
                                <p style="font-size: 0.75rem; color: #6b7280; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">{{ $post->body }}</p>
                            </div>

                            {{-- ボタンエリア --}}
                            <div style="padding: 8px 12px; display: flex; justify-content: space-between; align-items: center; min-height: 2.5rem;">
                                <a href="{{ route('posse-media.posts.show', $post) }}"
                                   style="font-size: 0.75rem; color: #6b7280; text-decoration: none;">
                                    詳細 →
                                </a>
                                @if (auth()->id() == $post->user_id)
                                    <div style="display: flex; gap: 6px;">
                                        <a href="{{ route('posse-media.posts.edit', $post) }}"
                                           style="background-color: #3b82f6; color: #111827; font-size: 0.75rem; padding: 4px 10px; border-radius: 4px; text-decoration: none;">
                                            編集
                                        </a>
                                        <form method="POST" action="{{ route('posse-media.posts.destroy', $post) }}"
                                              onsubmit="return confirm('削除しますか？')" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    style="background-color: #ef4444; color: #111827; font-size: 0.75rem; padding: 4px 10px; border-radius: 4px; border: none; cursor: pointer;">
                                                削除
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white shadow rounded-lg p-8 text-center text-gray-400">
                    まだ投稿がありません。
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
