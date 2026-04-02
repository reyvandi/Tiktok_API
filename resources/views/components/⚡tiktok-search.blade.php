<div class="container">

    <h1>TikTok User Search</h1>

    <div class="search-box">
        <input
            type="text"
            wire:model="username"
            wire:keydown.enter="search"
            placeholder="Masukkan username TikTok..."
        />
        <td style="padding: 10px 14px; text-align: center;">
            <button
                wire:click="refreshPost({{ $index }})"
                type="button"
                title="Refresh post ini"
                style="background: none; border: 0.5px solid #ccc; border-radius: 6px; padding: 4px 10px; cursor: pointer; font-size: 14px; color: #555;">
                ↻
            </button>
        </td>
    </div>

    @if($error)
        <p class="error">{{ $error }}</p>
    @endif

    @if($userData)
        <div class="user-info">
            <img src="{{ $userData['avatar'] }}" alt="avatar">
            <div class="user-detail">
                <h2>{{ $userData['nickname'] }}</h2>
                <p>@{{ $userData['username'] }}
                    @if($userData['verified']) ✅ @endif
                    @if($userData['private']) 🔒 @endif
                </p>
                <div class="stats">
                    <div><strong>{{ number_format($userData['followers']) }}</strong><span>Followers</span></div>
                    <div><strong>{{ number_format($userData['following']) }}</strong><span>Following</span></div>
                    <div><strong>{{ number_format($userData['likes']) }}</strong><span>Likes</span></div>
                    <div><strong>{{ number_format($userData['videos']) }}</strong><span>Videos</span></div>
                </div>
            </div>
        </div>

        @if(count($posts) > 0)
            <h3>Posts</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th>❤️ Like</th>
                        <th>💬 Komentar</th>
                        <th>🔗 Share</th>
                        <th>🔖 Simpan</th>
                        <th>▶️ Views</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $index => $post)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $post['tanggal'] }}</td>
                            <td>{{ $post['desc'] }}</td>
                            <td>{{ number_format($post['like']) }}</td>
                            <td>{{ number_format($post['komentar']) }}</td>
                            <td>{{ number_format($post['share']) }}</td>
                            <td>{{ number_format($post['simpan']) }}</td>
                            <td>{{ number_format($post['views']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Tidak ada post.</p>
        @endif
    @endif

</div>
