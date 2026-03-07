@extends('layouts.app')

@section('title', 'Hồ sơ ứng tuyển — ' . $job->title)

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const columns = document.querySelectorAll('.kanban-items');

        columns.forEach(col => {
            new Sortable(col, {
                group: 'shared', // set both lists to same group
                animation: 150,
                ghostClass: 'sortable-ghost',
                onEnd: function(evt) {
                    const itemEl = evt.item; // dragged HTMLElement
                    const toList = evt.to; // target list
                    const fromList = evt.from; // previous list

                    if (toList !== fromList) {
                        const status = toList.closest('.kanban-column').dataset.status;
                        const applicationId = itemEl.dataset.id;

                        // Update counts
                        document.getElementById('count-' + fromList.closest('.kanban-column').dataset.status).innerText = fromList.children.length;
                        document.getElementById('count-' + status).innerText = toList.children.length;

                        // Send AJAX request to update status
                        fetch(`/doanh-nghiep/ho-so/${applicationId}/trang-thai`, {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    status: status
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    if (window.showToast) {
                                        window.showToast('Thành công', data.message, 'success');
                                    }
                                } else {
                                    if (window.showToast) {
                                        window.showToast('Lỗi', 'Có lỗi xảy ra', 'error');
                                    }
                                }
                            })
                            .catch(err => {
                                console.error(err);
                                if (window.showToast) {
                                    window.showToast('Lỗi', 'Không thể kết nối đến máy chủ', 'error');
                                }
                            });
                    }
                },
            });
        });
    });
</script>
@endpush

@section('content')
<style>
    .kanban-board {
        display: flex;
        gap: 24px;
        align-items: flex-start;
        overflow-x: auto;
        padding-bottom: 24px;
        /* margin-top: 20px; */
    }

    .kanban-column {
        flex: 1;
        min-width: 320px;
        max-width: 400px;
        max-height: calc(100vh - 220px);
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 16px;
        padding-bottom: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .kanban-column-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 600;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--border);
    }

    .kanban-column[data-status="reviewing"] .kanban-column-header {
        border-bottom-color: var(--warning);
        color: var(--warning);
    }

    .kanban-column[data-status="accepted"] .kanban-column-header {
        border-bottom-color: var(--success);
        color: var(--success);
    }

    .kanban-column[data-status="rejected"] .kanban-column-header {
        border-bottom-color: var(--error);
        color: var(--error);
    }

    .kanban-count {
        background: var(--surface-2);
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 13px;
        color: var(--text-muted);
    }

    .kanban-items {
        flex: 1;
        min-height: 150px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-bottom: 16px;
        padding-right: 4px;
    }

    /* Scrollbar styling for kanban columns */
    .kanban-items::-webkit-scrollbar {
        width: 6px;
    }

    .kanban-items::-webkit-scrollbar-track {
        background: transparent;
    }

    .kanban-items::-webkit-scrollbar-thumb {
        background: var(--border);
        border-radius: 4px;
    }

    .kanban-items::-webkit-scrollbar-thumb:hover {
        background: var(--text-muted);
    }

    .kanban-item {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 16px;
        cursor: grab;
        transition: box-shadow 0.2s, transform 0.2s, border-color 0.2s;
    }

    .kanban-item:hover {
        border-color: var(--primary);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .kanban-item:active {
        cursor: grabbing;
    }

    .kanban-item.sortable-ghost {
        opacity: 0.4;
        background: var(--surface-2);
        border-style: dashed;
    }

    .kanban-item-title {
        font-weight: 600;
        margin-bottom: 4px;
        font-size: 15px;
        display: flex;
        justify-content: space-between;
    }

    .kanban-item-meta {
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 12px;
    }

    .kanban-item-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 12px;
    }
</style>

<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;gap:12px">
            <a href="{{ route('company.jobs.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:14px">← Tin tuyển dụng</a>
            <span style="color:var(--border)">/</span>
            <div class="page-title">{{ $job->title }}</div>
        </div>
        <div class="page-subtitle">{{ $applications->count() }} hồ sơ đã nộp</div>
    </div>
</div>

<div class="page-body">
    <div class="container" style="overflow-x: auto;">
        @php
        $reviewing = $applications->where('status', 'reviewing');
        $accepted = $applications->where('status', 'accepted');
        $rejected = $applications->where('status', 'rejected');
        @endphp

        <div class="kanban-board">

            <!-- Cột Đang xem xét -->
            <div class="kanban-column" data-status="reviewing">
                <div class="kanban-column-header">
                    <span><i class="fas fa-clock"></i> Đang xem xét</span>
                    <span class="kanban-count" id="count-reviewing">{{ $reviewing->count() }}</span>
                </div>
                <div class="kanban-items" id="list-reviewing">
                    @foreach($reviewing as $app)
                    @include('company.applications._kanban_item', ['app' => $app])
                    @endforeach
                </div>
            </div>

            <!-- Cột Chấp nhận phỏng vấn -->
            <div class="kanban-column" data-status="accepted">
                <div class="kanban-column-header">
                    <span><i class="fas fa-check-circle"></i> Chấp nhận phỏng vấn</span>
                    <span class="kanban-count" id="count-accepted">{{ $accepted->count() }}</span>
                </div>
                <div class="kanban-items" id="list-accepted">
                    @foreach($accepted as $app)
                    @include('company.applications._kanban_item', ['app' => $app])
                    @endforeach
                </div>
            </div>

            <!-- Cột Từ chối -->
            <div class="kanban-column" data-status="rejected">
                <div class="kanban-column-header">
                    <span><i class="fas fa-times-circle"></i> Từ chối</span>
                    <span class="kanban-count" id="count-rejected">{{ $rejected->count() }}</span>
                </div>
                <div class="kanban-items" id="list-rejected">
                    @foreach($rejected as $app)
                    @include('company.applications._kanban_item', ['app' => $app])
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>
@endsection