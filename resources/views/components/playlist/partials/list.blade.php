<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th>#</th>
            <th>judul lagu</th>
            <th>artis</th>
            <th>genre</th>
            <th>rating</th>
            <th>mood</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($playlists as $playlist)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $playlist->judul_lagu }}</td>
                <td>{{ $playlist->penyanyi }}</td>
                <td>{{ $playlist->genre }}</td>
                <td>{{ $playlist->rating }}</td>
                <td>{{ $playlist->mood }}</td>
                <td class="text-end">
                    <a href="{{ route('playlist.show', $playlist->id) }}" class="btn btn-info btn-sm">
                        <i class="bi bi-card-text"></i>
                    </a>
                    <a href="{{ route('playlist.edit', $playlist->id) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    <form method="POST" class="d-inline" action="{{ route('playlist.destroy', $playlist->id) }}"
                        onsubmit="return confirm('Yakin hapus data?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
