<x-main-layout>
    <h1>Edit Lagu</h1>
    <div class="card shadow">
        <form class="card-body" method="POST" action="{{ route('playlist.update', $playlist->id)}}">
            @csrf
            @method('PUT')
            @include('components.playlist.partials._form',['update' => true])
        </form>
    </div>
</x-main-layout>