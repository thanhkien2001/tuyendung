<div class="kanban-item" data-id="{{ $app->id }}">
    <div class="kanban-item-title">
        <a href="{{ route('company.applications.show', $app) }}" style="color:var(--text);text-decoration:none">{{ $app->candidate->name }}</a>
        <div class="avatar" style="width:24px;height:24px;font-size:10px;flex-shrink:0" title="{{ $app->candidate->name }}">
            @if($app->candidate->avatar)
            <img src="{{ Storage::url($app->candidate->avatar) }}" alt="">
            @else
            {{ strtoupper(substr($app->candidate->name, 0, 1)) }}
            @endif
        </div>
    </div>
    <div class="kanban-item-meta">
        <i class="fas fa-envelope" style="color:var(--text-muted);margin-right:4px"></i> {{ $app->candidate->email }}
    </div>
    @if($app->candidate->candidateProfile?->title)
    <div class="kanban-item-meta" style="font-weight: 500;">
        {{ $app->candidate->candidateProfile->title }}
    </div>
    @endif

    @if($app->cover_letter)
    <div style="font-size:12px;color:var(--text-muted);line-height:1.4;margin-bottom:12px;padding:8px;background:var(--surface-2);border-radius:4px;">
        <i class="fas fa-quote-left" style="opacity:0.3;margin-right:4px"></i>
        {{ Str::limit($app->cover_letter, 60) }}
    </div>
    @endif

    <div style="display:flex;justify-content:space-between;align-items:center;font-size:11px;color:var(--text-muted);border-top:1px solid var(--border);padding-top:10px;">
        <span><i class="fas fa-calendar-alt"></i> {{ $app->created_at->format('d/m/Y') }}</span>
        @if($app->candidate->candidateProfile?->cv_file)
        <a href="{{ url('storage/' . $app->candidate->candidateProfile->cv_file) }}" target="_blank" style="color:var(--primary);text-decoration:none">
            <i class="fas fa-file-pdf"></i> Xem CV
        </a>
        @endif
    </div>
</div>