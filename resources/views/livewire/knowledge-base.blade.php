<div>
    <div class="lg:col-span-5">
        <h2 class="text-3xl font-semibold tracking-wide text-gray-900 sm:text-4xl">Knowledge Base</h2>

        <p class="mt-4 text-base/7 text-gray-600">A comprehensive self-service guides for some common problems you may be facing.</p>        
        <p class="mt-4 text-base/7 text-gray-600">Can't find the answer you're looking for? Reach out to our customer support team!</p>
    </div>

    <form x-data="{ isTyping: false }">
        <div class="flex justify-between flex-col md:flex-row gap-4 mt-2">
            <input
                class="p-4 w-full border rounded-md bg-gray-400 dark:bg-gray-600 text-gray-800 dark:text-gray-200"
                wire:model.live.debounce.500ms="search_text"
                x-bind:input="isTyping = true"
                x-bind:keydown.debounce.500ms="isTyping = false"
                type="text"
                placeholder="Search an article..."
            />

            <button
                wire:click.prevent="clear"
                class="text-white font-medium rounded-md p-4 bg-indigo-600 disabled:bg-gray-600 disabled:hover:cursor-not-allowed hover:cursor-pointer"
                {{ empty($search_text) ? 'disabled' : '' }}
            >
                Clear
            </button>
        </div>
    </form>

    <dl class="my-4 divide-y divide-gray-900/10 py-6 space-y-4">
        @forelse ($results as $index => $result)
            <div x-data="{ isOpened: false }">
                <dt>
                    <button
                        x-on:click="isOpened = !isOpened;"
                        class="flex w-full items-start justify-between text-gray-800 dark:text-gray-200 hover:cursor-pointer"
                        aria-controls="faq-{{ $index }}"
                        aria-expanded="false"
                        type="button"
                    >
                        <span class="text-base/7 font-semibold">{{ $result->title }}</span>
                        <span class="ml-6 flex h-7 items-center">
                            <svg
                                x-bind:class="{ 'rotate-180': isOpened, 'rotate-90': !isOpened }"
                                class="size-6 transition duration-300 ease-in-out"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                aria-hidden="true"
                                data-slot="icon"
                            >
                                {{-- Plus icon --}}
                                <path :class="{'hidden': isOpened, 'inline-flex': !isOpened }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                                {{-- Minus icon --}}
                                <path :class="{'hidden': !isOpened, 'inline-flex': isOpened }" class="hidden" stroke-linecap="round" stroke-linejoin="round" d="M18 12H6" />
                            </svg>
                        </span>
                    </button>
                </dt>

                <dd
                    x-show="isOpened"
                    x-transition:enter="transition-all ease-out duration-300"
                    x-transition:enter-start="opacity-0 transform -translate-y-2"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-end="opacity-0 transform -translate-y-4"
                    class="transition-all indent-2 mt-4 mb-6 pr-10"
                    id="faq-{{ $index }}"
                >
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $result->content }}</p>
                </dd>
            </div>
        @empty
            <p class="text-sm text-red-600 dark:text-red-400">No articles found.</p>
        @endforelse
    </dl>
</div>
