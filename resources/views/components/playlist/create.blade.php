<x-main-layout>
    <Tambah>Tambah Playlist Musik</h1>
        <div class="card shadow">
            <form class="card-body" method="POST" action="{{ route('playlist.store') }}">
                
                @csrf
                    @include('components.playlist.partials._form')
            </form>
</x-main-layout>