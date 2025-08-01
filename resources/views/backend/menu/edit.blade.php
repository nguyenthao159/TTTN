<div>
    <!-- When there is no desire, all things are at peace. - Laozi -->
</div>

<form action="{{ route('admin.menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <!-- ... form fields ... -->
</form>
<a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">Back to List</a>
