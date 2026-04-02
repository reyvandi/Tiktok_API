<div class="container">

    <h1 style="font-size: 22px; font-weight: 500; margin-bottom: 1.5rem;">TikTok Lookup</h1>

    <div style="display: flex; gap: 8px; margin-bottom: 1.5rem;">
        <input
            type="text"
            wire:model="username"
            wire:keydown.enter="search"
            placeholder="Masukkan username TikTok..."
            style="flex: 1; padding: 10px 14px; border: 0.5px solid #ccc; border-radius: 8px; font-size: 15px; outline: none;"
        />
        <button
            wire:click="search"
            style="padding: 10px 20px; background: #000; color: #fff; border: none; border-radius: 8px; font-size: 15px; cursor: pointer;">
            Cari
        </button>
    </div>

    @if($error)
        <p style="color: #c0392b; margin-bottom: 1rem;">{{ $error }}</p>
    @endif

    @if($userData)
        {{-- USER INFO --}}
        <div style="background: #fff; border: 0.5px solid #ddd; border-radius: 12px; padding: 1.25rem; display: flex; gap: 1rem; align-items: center; margin-bottom: 1.5rem;">
            <img src="{{ $userData['avatar'] }}" alt="avatar" style="width: 72px; height: 72px; border-radius: 50%; object-fit: cover;">
            <div style="flex: 1;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                    <span style="font-size: 18px; font-weight: 500;">{{ $userData['nickname'] }}</span>
                    @if($userData['verified'])
                        <span style="background: #e8f4fd; color: #1a6fa8; font-size: 11px; padding: 2px 8px; border-radius: 6px;">Verified</span>
                    @endif
                    @if($userData['private'])
                        <span style="background: #fef3cd; color: #856404; font-size: 11px; padding: 2px 8px; border-radius: 6px;">Private</span>
                    @endif
                </div>
                <p style="font-size: 13px; color: #666; margin-bottom: 12px;">@{{ $userData['username'] }}</p>
                <div style="display: flex; gap: 1.5rem;">
                    <div><p style="font-size: 16px; font-weight: 500;">{{ number_format($userData['followers']) }}</p><p style="font-size: 12px; color: #888;">Followers</p></div>
                    <div><p style="font-size: 16px; font-weight: 500;">{{ number_format($userData['following']) }}</p><p style="font-size: 12px; color: #888;">Following</p></div>
                    <div><p style="font-size: 16px; font-weight: 500;">{{ number_format($userData['likes']) }}</p><p style="font-size: 12px; color: #888;">Likes</p></div>
                    <div><p style="font-size: 16px; font-weight: 500;">{{ number_format($userData['videos']) }}</p><p style="font-size: 12px; color: #888;">Videos</p></div>
                </div>
            </div>
        </div>

        {{-- POSTS TABLE --}}
        @if(count($posts) > 0)
            <h2 style="font-size: 16px; font-weight: 500; margin-bottom: 1rem;">Posts ({{ count($posts) }})</h2>
            <div style="background: #fff; border: 0.5px solid #ddd; border-radius: 12px; overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                    <thead>
                        <tr style="background: #f9f9f9; border-bottom: 0.5px solid #ddd;">
                            <th style="padding: 10px 14px; text-align: left; font-weight: 500; color: #555;">#</th>
                            <th style="padding: 10px 14px; text-align: left; font-weight: 500; color: #555;">Tanggal</th>
                            <th style="padding: 10px 14px; text-align: left; font-weight: 500; color: #555;">Deskripsi</th>
                            <th style="padding: 10px 14px; text-align: right; font-weight: 500; color: #555;">Like</th>
                            <th style="padding: 10px 14px; text-align: right; font-weight: 500; color: #555;">Komentar</th>
                            <th style="padding: 10px 14px; text-align: right; font-weight: 500; color: #555;">Share</th>
                            <th style="padding: 10px 14px; text-align: right; font-weight: 500; color: #555;">Simpan</th>
                            <th style="padding: 10px 14px; text-align: right; font-weight: 500; color: #555;">Views</th>
                            <th style="padding: 10px 14px; text-align: center; font-weight: 500; color: #555;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $index => $post)
                            <tr style="border-bottom: 0.5px solid #f0f0f0;">
                                <td style="padding: 10px 14px; color: #888;">{{ $index + 1 }}</td>
                                <td style="padding: 10px 14px; color: #555; white-space: nowrap;">{{ $post['tanggal'] }}</td>
                                <td style="padding: 10px 14px; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $post['desc'] ?: '-' }}</td>
                                <td style="padding: 10px 14px; text-align: right;">{{ number_format($post['like']) }}</td>
                                <td style="padding: 10px 14px; text-align: right;">{{ number_format($post['komentar']) }}</td>
                                <td style="padding: 10px 14px; text-align: right;">{{ number_format($post['share']) }}</td>
                                <td style="padding: 10px 14px; text-align: right;">{{ number_format($post['simpan']) }}</td>
                                <td style="padding: 10px 14px; text-align: right;">{{ number_format($post['views']) }}</td>
                                <td style="padding: 10px 14px; text-align: center;">
                                    <button
                                        wire:click="refreshPost({{ $index }})"
                                        title="Refresh post ini"
                                        style="background: none; border: 0.5px solid #ccc; border-radius: 6px; padding: 4px 10px; cursor: pointer; font-size: 14px; color: #555;">
                                        ↻
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="color: #888;">Tidak ada post.</p>
        @endif
    @endif

</div>
