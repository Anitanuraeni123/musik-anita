<div class="row mb-3 align-items-center">
    <div class="col-md-6">
<a href="{{ route('playlist.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-circle"></i>tambah musik</a> 
</div>
        <form class="col input-group" method="get" action="?">
            <input type="text" name="search" class="form-control" 
            placeholder="Cari musik..."
                value="{{ request()->search }}">

            <button type="submit" class="btn btn-outline-secondary">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>
