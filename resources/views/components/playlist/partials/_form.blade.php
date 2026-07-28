<div class="row">

    <div class="col-md-6">
        <x-input name="judul_lagu" :value="$playlist->judul_lagu ?? ''">
            Judul Lagu
        </x-input>

        <x-input name="penyanyi" :value="$playlist->penyanyi ?? ''">
            Penyanyi
        </x-input>
        <x-input name="genre" :value="$playlist->genre ?? ''">
            genre
        </x-input>

        {{-- Rating ENUM --}}
        <div class="mb-3">
            <label for="rating" class="form-label">Rating</label>
            <select name="rating" id="rating" class="form-control">
                @foreach([0,1,2,3,4,5] as $r)
                    <option value="{{ $r }}" 
                        {{ (isset($playlist) && $playlist->rating == $r) ? 'selected' : '' }}>
                        {{ $r }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-md-6">

        {{-- Mood ENUM --}}
        <div class="mb-3">
            <label for="mood" class="form-label">Mood Lagu</label>
            <select name="mood" id="mood" class="form-control">
                @foreach(['Senang','Sedih','Semangat','Santai'] as $m)
                    <option value="{{ $m }}" 
                        {{ (isset($playlist) && $playlist->mood == $m) ? 'selected' : '' }}>
                        {{ ucfirst($m) }}
                    </option>
                @endforeach
            </select>
        </div>


    </div>

</div>

<button type="submit" class="btn btn-primary">
    <i class="bi bi-database"></i>
    {{ isset($update) ? 'Update' : 'Simpan' }}
</button>

<a href="{{ route('playlist.index') }}" class="btn btn-outline-secondary">
    Kembali
</a>