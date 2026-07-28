<x-main-layout>
    <h1>playlist musik</h1>

    <div class="card shadow">
        <div class="card-body">

            @include('components.playlist.partials.toolbar')


            @if (session('success'))
                <div class="alert alert-success mt-3" role="alert">
                    {{ session('success') }}
                </div>
            @endif
        </div>
<div class="card-body">
        @include('components.playlist.partials.list')
</div>
    <div class="card-body">
        {{ $playlists->links() }}
    </div>
</x-main-layout>
