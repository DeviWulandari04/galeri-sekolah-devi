<div class="comment-item" id="comment-{{ $comment->id }}">
    <div class="comment-head">
        <span class="comment-name">{{ $comment->user?->name ?? $comment->nama }}</span>
        <span class="comment-time">{{ $comment->created_at->diffForHumans() }}</span>
    </div>
    <p class="comment-text">{{ $comment->isi }}</p>
</div>
