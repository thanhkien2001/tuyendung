@extends('layouts.app')

@section('title', 'Dashboard Ứng viên')

@push('styles')
<style>
    .ai-section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .ai-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        background: linear-gradient(135deg, rgba(233, 69, 96, .12), rgba(124, 58, 237, .12));
        border: 1px solid rgba(124, 58, 237, .25);
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: #7c3aed;
        letter-spacing: .03em;
    }

    .ai-card-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }

    .application-row {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid var(--border);
    }

    .application-row:last-child {
        border-bottom: none;
    }

    .app-job-title {
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
    }

    .app-job-title a {
        text-decoration: none;
        color: inherit;
    }

    .app-job-title a:hover {
        color: var(--accent);
    }

    .app-company {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .profile-completion {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px;
    }

    .progress-bar {
        width: 100%;
        height: 6px;
        background: var(--surface-3);
        border-radius: 3px;
        overflow: hidden;
        margin: 8px 0;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--accent), #f97316);
        border-radius: 3px;
        transition: width .6s ease;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <div class="page-title">Xin chào, {{ Str::limit($user->name, 20) }} 👋</div>
                <div class="page-subtitle">Quản lý hồ sơ và theo dõi ứng tuyển của bạn</div>
            </div>
            <div style="display:flex;gap:12px;">
                <a href="{{ route('candidate.cv-builder.index') }}" class="btn btn-primary"><i class="fas fa-file-pdf" style="margin-right:8px;"></i> Xuất CV PDF</a>
                <a href="{{ route('candidate.profile.edit') }}" class="btn btn-outline">Cập nhật hồ sơ</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        @if($profile && !$profile->is_seeking)
        <div class="alert" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: #b91c1c; border-radius: var(--radius); padding: 16px 20px; margin-bottom: 24px; display: flex; align-items: flex-start; gap: 12px;">
            <i class="fas fa-user-secret" style="font-size: 20px; margin-top: 2px;"></i>
            <div>
                <strong style="display: block; margin-bottom: 4px;">Hồ sơ của bạn đang ở chế độ ẩn danh</strong>
                <span style="font-size: 14px;">Bạn đã tắt trạng thái tìm việc. Các Nhà Tuyển Dụng sẽ không thể tìm thấy hồ sơ của bạn trên hệ thống. Trạng thái này không ảnh hưởng đến các công việc bạn trực tiếp ứng tuyển.</span>
                <div style="margin-top: 8px;">
                    <a href="{{ route('candidate.profile.edit') }}" style="color: #b91c1c; font-weight: 600; font-size: 14px; text-decoration: underline;">Thay đổi trạng thái</a>
                </div>
            </div>
        </div>
        @endif

        {{-- Stats row --}}
        <div class="grid grid-3" style="margin-bottom:24px">
            <div class="stat-box accent-border">
                <div class="stat-label">Đã ứng tuyển</div>
                <div class="stat-value">{{ $applications->count() }}</div>
                <div class="stat-desc">vị trí</div>
            </div>
            <div class="stat-box success-border">
                <div class="stat-label">Được chấp nhận</div>
                <div class="stat-value">{{ $applications->where('status','accepted')->count() }}</div>
                <div class="stat-desc">hồ sơ</div>
            </div>
            <div class="stat-box info-border">
                <div class="stat-label">Đang xem xét</div>
                <div class="stat-value">{{ $applications->where('status','reviewing')->count() }}</div>
                <div class="stat-desc">hồ sơ</div>
            </div>
        </div>

        <div class="grid" style="grid-template-columns:1fr 320px;gap:24px">
            {{-- Main column --}}
            <div>
                {{-- AI Suggestions --}}
                <div class="card" style="margin-bottom:20px">
                    <div class="ai-section-header">
                        <div class="card-title" style="margin:0">Gợi ý việc làm</div>
                        @if($aiAvailable)
                        <div class="ai-label">✦ Gemini AI</div>
                        @else
                        <div style="display:inline-flex;align-items:center;gap:5px;padding:4px 12px;background:var(--surface-3);border:1px solid var(--border);border-radius:20px;font-size:12px;font-weight:500;color:var(--text-muted)">⚡ Gợi ý theo kỹ năng</div>
                        @endif
                    </div>

                    @if(empty($aiSuggestions))
                    @if(!$profile || empty($profile->skills))
                    <div style="padding:32px;text-align:center;background:var(--surface-2);border-radius:var(--radius-sm)">
                        <div style="font-size:32px;margin-bottom:12px;opacity:.5">🤖</div>
                        <div style="font-size:14px;font-weight:600;color:var(--text);margin-bottom:6px">AI chưa có dữ liệu để phân tích</div>
                        <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px">Điền kỹ năng vào hồ sơ để AI gợi ý việc làm phù hợp nhất</p>
                        <a href="{{ route('candidate.profile.edit') }}" class="btn btn-primary btn-sm">Cập nhật kỹ năng →</a>
                    </div>
                    @else
                    <div style="padding:32px;text-align:center">
                        <div style="font-size:13px;color:var(--text-muted)">Chưa có việc làm phù hợp trong hệ thống</div>
                    </div>
                    @endif
                    @else
                    <div class="ai-card-grid">
                        @foreach($aiSuggestions as $suggestion)
                        <div class="ai-card">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
                                <div>
                                    <div style="font-size:14px;font-weight:600;color:var(--text);margin-bottom:2px">
                                        <a href="{{ route('jobs.show', $suggestion['job']) }}" style="text-decoration:none;color:inherit" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='inherit'">
                                            {{ $suggestion['job']->title }}
                                        </a>
                                    </div>
                                    <div style="font-size:12px;color:var(--text-muted)">
                                        {{ $suggestion['job']->company->companyProfile?->company_name ?? $suggestion['job']->company->name }}
                                    </div>
                                </div>
                                <div class="ai-score">{{ $suggestion['score'] }}%</div>
                            </div>
                            <div class="score-bar">
                                <div class="score-fill" data-score="{{ $suggestion['score'] }}" style="width:0%"></div>
                            </div>
                            <div class="ai-reason">{{ $suggestion['reason'] }}</div>
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-top:12px">
                                <span class="tag">{{ $suggestion['job']->location }}</span>
                                <a href="{{ route('jobs.show', $suggestion['job']) }}" class="btn btn-sm btn-outline">Xem →</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                {{-- Applications --}}
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Lịch sử ứng tuyển</div>
                        <span style="font-size:13px;color:var(--text-muted)">{{ $applications->count() }} hồ sơ</span>
                    </div>
                    @if($applications->isEmpty())
                    <div class="empty-state" style="padding:32px">
                        <div class="empty-state-icon">📄</div>
                        <h3>Chưa có hồ sơ nào</h3>
                        <p>Bắt đầu tìm kiếm và ứng tuyển việc làm</p>
                        <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-sm" style="margin-top:12px">Tìm việc →</a>
                    </div>
                    @else
                    @foreach($applications as $app)
                    <div class="application-row">
                        <div class="company-logo" style="width:40px;height:40px;font-size:15px;flex-shrink:0">
                            {{ strtoupper(substr($app->job->company->companyProfile?->company_name ?? $app->job->company->name, 0, 1)) }}
                        </div>
                        <div style="flex:1;min-width:0">
                            <div class="app-job-title">
                                <a href="{{ route('jobs.show', $app->job) }}">{{ $app->job->title }}</a>
                            </div>
                            <div class="app-company">{{ $app->job->company->companyProfile?->company_name ?? $app->job->company->name }}</div>
                        </div>
                        <div style="text-align:right;flex-shrink:0">
                            <span class="status status-{{ $app->status }}">{{ $app->status_label }}</span>
                            <div style="font-size:11px;color:var(--text-muted);margin-top:4px">{{ $app->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>

            {{-- Right sidebar --}}
            <div>
                {{-- Profile completion --}}
                <div class="profile-completion" style="margin-bottom:16px">
                    <div style="font-size:14px;font-weight:600;margin-bottom:12px">Hồ sơ của bạn</div>
                    @php
                    $completedFields = 0;
                    $totalFields = 8;
                    if($profile) {
                    if($profile->title) $completedFields++;
                    if($profile->summary) $completedFields++;
                    if($profile->skills) $completedFields++;
                    if($profile->education) $completedFields++;
                    if($profile->experience_years) $completedFields++;
                    if($profile->cv_file) $completedFields++;
                    if($profile->github_link) $completedFields++;
                    if($profile->behance_link) $completedFields++;
                    }
                    $percent = $totalFields > 0 ? round($completedFields / $totalFields * 100) : 0;
                    @endphp
                    <div style="display:flex;justify-content:space-between;align-items:center">
                        <span style="font-size:12px;color:var(--text-muted)">Mức độ hoàn thiện</span>
                        <span style="font-size:14px;font-weight:700;color:{{ $percent >= 80 ? 'var(--success)' : 'var(--accent)' }}">{{ $percent }}%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width:{{ $percent }}%"></div>
                    </div>
                    <div style="font-size:12px;color:var(--text-muted);margin-bottom:14px">{{ $completedFields }}/{{ $totalFields }} mục đã điền</div>
                    <a href="{{ route('candidate.profile.edit') }}" class="btn btn-outline btn-sm" style="width:100%;justify-content:center">Chỉnh sửa hồ sơ</a>
                </div>

                {{-- Latest jobs --}}
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Việc làm mới</div>
                    </div>
                    @foreach($latestJobs as $lj)
                    <a href="{{ route('jobs.show', $lj) }}" style="display:block;padding:10px 0;border-bottom:1px solid var(--border);text-decoration:none" onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
                        <div style="font-size:13px;font-weight:600;color:var(--text)">{{ $lj->title }}</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:2px">{{ $lj->company->companyProfile?->company_name ?? $lj->company->name }} · {{ $lj->location }}</div>
                    </a>
                    @endforeach
                    <a href="{{ route('jobs.index') }}" style="display:block;padding-top:12px;font-size:13px;color:var(--accent);text-decoration:none;font-weight:500">Xem tất cả →</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Chatbot Widget --}}
    <div id="ai-chat-btn" onclick="toggleChat()" style="position:fixed;bottom:30px;right:30px;width:60px;height:60px;background:linear-gradient(135deg,var(--accent),#f97316);border-radius:50%;box-shadow:0 8px 24px rgba(233,69,96,0.3);display:flex;align-items:center;justify-content:center;color:white;font-size:30px;cursor:pointer;z-index:9999;transition:transform 0.3s ease;">
        🤖
    </div>

    <div id="ai-chat-window" style="position:fixed;bottom:100px;right:30px;width:350px;height:500px;background:var(--surface);border-radius:16px;box-shadow:0 12px 40px rgba(0,0,0,0.15);border:1px solid var(--border);display:none;flex-direction:column;z-index:9998;overflow:hidden;opacity:0;transition:opacity 0.3s ease;">
        <div style="padding:16px 20px;background:linear-gradient(135deg,var(--surface-2),var(--surface));border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="font-size:24px;">🤖</div>
                <div>
                    <div style="font-weight:700;font-size:15px;color:var(--text);">Trợ lý Nghề nghiệp</div>
                    <div style="font-size:12px;color:var(--accent);font-weight:600;">✦ TuyenDung AI</div>
                </div>
            </div>
            <button onclick="toggleChat()" style="background:none;border:none;color:var(--text-muted);font-size:20px;cursor:pointer;">&times;</button>
        </div>

        <div id="chat-messages" style="flex:1;overflow-y:auto;padding:20px;display:flex;flex-direction:column;gap:16px;">
            <div class="msg ai">
                <div class="msg-bubble">Chào bạn {{ strtok($user->name, ' ') }}! 👋 Mình là Trợ lý AI của TuyenDung.vn. Mình có thể giúp gì cho bạn hôm nay? (Ví dụ: Tìm việc làm nào phù hợp với tôi?)</div>
            </div>
        </div>

        <div style="padding:16px;border-top:1px solid var(--border);background:var(--surface-2);">
            <form id="chat-form" style="display:flex;gap:10px;" onsubmit="sendChatMessage(event)">
                <input type="text" id="chat-input" placeholder="Nhập câu hỏi..." style="flex:1;padding:12px 16px;border:1px solid var(--border);border-radius:24px;background:var(--surface);color:var(--text);outline:none;font-size:14px;" autocomplete="off" required>
                <button type="submit" id="chat-submit" style="width:40px;height:40px;border-radius:50%;background:var(--accent);border:none;color:white;display:flex;align-items:center;justify-content:center;cursor:pointer;">
                    ➤
                </button>
            </form>
        </div>
    </div>

    <style>
        .msg {
            display: flex;
            max-width: 85%;
        }

        .msg.user {
            align-self: flex-end;
        }

        .msg.ai {
            align-self: flex-start;
        }

        .msg-bubble {
            padding: 12px 16px;
            border-radius: 18px;
            font-size: 13.5px;
            line-height: 1.5;
            word-wrap: break-word;
        }

        .msg.user .msg-bubble {
            background: var(--accent);
            color: white;
            border-bottom-right-radius: 4px;
        }

        .msg.ai .msg-bubble {
            background: var(--surface-3);
            color: var(--text);
            border-bottom-left-radius: 4px;
        }

        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 16px 20px;
            background: var(--surface-3);
            border-radius: 18px;
            border-bottom-left-radius: 4px;
            align-self: flex-start;
            margin-bottom: 20px;
        }

        .typing-indicator span {
            width: 6px;
            height: 6px;
            background: var(--text-muted);
            border-radius: 50%;
            animation: bounce 1.4s infinite ease-in-out both;
        }

        .typing-indicator span:nth-child(1) {
            animation-delay: -0.32s;
        }

        .typing-indicator span:nth-child(2) {
            animation-delay: -0.16s;
        }

        @keyframes bounce {

            0%,
            80%,
            100% {
                transform: scale(0);
            }

            40% {
                transform: scale(1);
            }
        }
    </style>

    <script>
        let chatHistory = [];
        const chatBtn = document.getElementById('ai-chat-btn');
        const chatWindow = document.getElementById('ai-chat-window');
        const messagesEl = document.getElementById('chat-messages');
        const inputEl = document.getElementById('chat-input');
        const submitBtn = document.getElementById('chat-submit');

        function toggleChat() {
            if (chatWindow.style.display === 'none') {
                chatWindow.style.display = 'flex';
                setTimeout(() => chatWindow.style.opacity = '1', 10);
                inputEl.focus();
            } else {
                chatWindow.style.opacity = '0';
                setTimeout(() => chatWindow.style.display = 'none', 300);
            }
        }

        // Format markdown to simple html
        function parseMarkdown(text) {
            let html = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
            html = html.replace(/\*(.*?)\*/g, '<em>$1</em>');
            html = html.replace(/\n/g, '<br>');
            return html;
        }

        async function sendChatMessage(e) {
            e.preventDefault();
            const text = inputEl.value.trim();
            if (!text) return;

            // User message
            appendMessage('user', text);
            chatHistory.push({
                role: 'user',
                content: text
            });
            inputEl.value = '';
            inputEl.disabled = true;
            submitBtn.disabled = true;

            // Show typing indicator
            const typingEl = document.createElement('div');
            typingEl.className = 'typing-indicator';
            typingEl.innerHTML = '<span></span><span></span><span></span>';
            messagesEl.appendChild(typingEl);
            scrollToBottom();

            try {
                const res = await fetch('{{ route("candidate.chat") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        message: text,
                        history: chatHistory
                    })
                });
                const data = await res.json();

                // Remove typing indicator
                typingEl.remove();

                if (data.success) {
                    appendMessage('ai', data.reply);
                    chatHistory.push({
                        role: 'ai',
                        content: data.reply
                    });
                } else {
                    appendMessage('ai', data.reply || 'Đã có lỗi xảy ra.');
                }
            } catch (err) {
                typingEl.remove();
                appendMessage('ai', 'Lỗi kết nối đến máy chủ AI.');
            }

            inputEl.disabled = false;
            submitBtn.disabled = false;
            inputEl.focus();
        }

        function appendMessage(role, text) {
            const div = document.createElement('div');
            div.className = `msg ${role}`;

            const bubble = document.createElement('div');
            bubble.className = 'msg-bubble';
            bubble.innerHTML = parseMarkdown(text);

            div.appendChild(bubble);
            messagesEl.appendChild(div);
            scrollToBottom();
        }

        function scrollToBottom() {
            messagesEl.scrollTop = messagesEl.scrollHeight;
        }
    </script>
    @endsection