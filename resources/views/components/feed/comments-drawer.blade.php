@props(['postId'])

<div class="comments-section overflow-hidden transition-all duration-300 ease-in-out" id="comments-section-{{ $postId }}" style="max-height: 0">
    <div class="border-t border-[var(--border-color)] mt-3 pt-3 px-2">
        <div class="space-y-3 max-h-80 overflow-y-auto" data-comments-list>
            <p class="text-[var(--text-muted)] text-sm text-center py-4">Carregando...</p>
        </div>

        <form class="flex gap-2 mt-3 pb-1" data-comment-form>
            @csrf
            <input type="text" name="body" placeholder="Escreva um comentário..." maxlength="1000"
                class="flex-1 px-3 py-2 rounded-lg bg-[var(--bg-input)] text-[var(--text-primary)] placeholder:text-[var(--text-muted)] border border-[var(--border-color)] focus:border-accent focus:ring-2 focus:ring-accent/20 text-sm"
                required>
            <button type="submit"
                class="px-4 py-2 bg-accent text-[color:var(--text-on-accent,#ffffff)] rounded-lg text-sm font-bold cursor-pointer disabled:opacity-50 active:scale-95 transition-transform"
                disabled>
                Enviar
            </button>
        </form>
    </div>
</div>
