<div class="au-header">
    <h3 class="au-title"><strong>Active Users</strong></h3>
    <span class="au-count" title="Users online now">{{ $login_users->count() }}</span>
</div>

<div class="au-list">
    @forelse ($login_users as $row)
        <div class="au-row" title="{{ $row->user_name }} - {{ $row->user_role }}">
            <div class="au-avatar">
                {{ collect(explode(' ', trim($row->user_name)))->take(2)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}
                <span class="au-dot"></span>
            </div>
            <div class="au-info">
                <span class="au-name">{{ $row->user_name }}</span>
                <span class="au-role">{{ $row->user_role }}</span>
            </div>
        </div>
    @empty
        <div class="au-empty">No active users</div>
    @endforelse
</div>