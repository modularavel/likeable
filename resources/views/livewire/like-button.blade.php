<div class="inline-flex items-center gap-2">
    <button
        wire:click="like"
        type="button"
        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
               {{ $isLiked
                   ? 'bg-blue-100 text-blue-700 hover:bg-blue-200 dark:bg-blue-900 dark:text-blue-300 dark:hover:bg-blue-800'
                   : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700'
               }}
               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
        aria-label="Like"
    >
        <svg
            class="w-5 h-5 transition-transform duration-200 {{ $isLiked ? 'scale-110' : '' }}"
            fill="{{ $isLiked ? 'currentColor' : 'none' }}"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"
            />
        </svg>

        @if($showCount)
            <span class="text-sm font-medium">{{ $likesCount }}</span>
        @endif
    </button>

    @if($showDislike)
        <button
            wire:click="dislike"
            type="button"
            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg transition-all duration-200 ease-in-out
                   {{ $isDisliked
                       ? 'bg-red-100 text-red-700 hover:bg-red-200 dark:bg-red-900 dark:text-red-300 dark:hover:bg-red-800'
                       : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700'
                   }}
                   focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
            aria-label="Dislike"
        >
            <svg
                class="w-5 h-5 transition-transform duration-200 {{ $isDisliked ? 'scale-110' : '' }}"
                fill="{{ $isDisliked ? 'currentColor' : 'none' }}"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.736 3h4.018a2 2 0 01.485.06l3.76.94m-7 10v5a2 2 0 002 2h.096c.5 0 .905-.405.905-.904 0-.715.211-1.413.608-2.008L17 13V4m-7 10h2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5"
                />
            </svg>

            @if($showCount)
                <span class="text-sm font-medium">{{ $dislikesCount }}</span>
            @endif
        </button>
    @endif
</div>
