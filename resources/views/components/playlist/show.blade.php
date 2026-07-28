<x-main-layout>
    <h1>Detail Playlist Musik</h1>

    <div class="card shadow">
        <div class="card-body">

            <p><strong>Judul Lagu:</strong> {{ $Playlist->judul }}</p>
            <p><strong>Artis:</strong> {{ $Playlist->penyanyi }}</p>
            <p><strong>Genre:</strong> {{ $Playlist->genre }}</p>
            <p><strong>Rating:</strong> {{ $Playlist->rating }}</p>
            <p><strong>Mood:</strong> {{ $Playlist->mood }}</p>

                <p>
                    <a href="{{ route('playlist.edit', $Playlist->id) }}" class="btn btn-warning me-2">
                        <i class="bi bi-pencil-square"></i>edit musik
                    </a>
                
                <a href="{{ route('playlist.index') }}" class="btn btn-secondary me-2">
                    Kembali
                </a>
            </p>
        </div>
    </div>
</x-main-layout>
