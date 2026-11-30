@props(['postId'])

<div class="comments-section overflow-hidden transition-all duration-300 ease-in-out" id="comments-section-{{ $postId }}" style="max-height: 0">
    <div class="border-t border-zinc-800 dark:border-zinc-700 mt-3 pt-3 px-2">
        <div class="space-y-3 max-h-80 overflow-y-auto" data-comments-list>
            <p class="text-zinc-400 text-sm text-center py-4">Carregando...</p>
        </div>

        <form class="flex gap-2 mt-3 pb-1" data-comment-form>
            @csrf
            <input type="text" name="body" placeholder="Escreva um comentário..." maxlength="1000"
                class="flex-1 px-3 py-2 rounded-lg bg-zinc-800 dark:bg-zinc-900 text-zinc-100 dark:text-zinc-100 placeholder-zinc-500 border-0 focus:ring-2 focus:ring-zinc-500 dark:focus:ring-zinc-400 text-sm"
                required>
            <button type="submit"
                class="px-4 py-2 bg-zinc-900 dark:bg-zinc-950 text-white dark:text-white rounded-lg text-sm font-bold cursor-pointer disabled:opacity-50 active:scale-95 transition-transform"
                disabled>
                Enviar
            </button>
        </form>
    </div>
</div>
