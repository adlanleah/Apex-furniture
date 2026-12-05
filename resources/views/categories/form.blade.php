<x-layout :title="$category->exists ? 'Edit product line' : 'New product line'">
    <div class="page-head"><h1>{{ $category->exists ? 'Edit product line' : 'New product line' }}</h1></div>
    <div class="card" style="max-width:640px">
        <form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">
            @csrf @if($category->exists) @method('PUT') @endif
            <div class="field"><label>Name</label><input name="name" value="{{ old('name', $category->name) }}" required></div>
            <div class="field"><label>Description</label><textarea name="description" rows="3">{{ old('description', $category->description) }}</textarea></div>
            <div class="field"><label>Brand colour</label><input type="color" name="color" value="{{ old('color', $category->color) }}" style="height:46px;padding:4px"></div>
            <button class="btn btn-amber">Save</button>
            <a class="btn btn-ghost" href="{{ route('categories.index') }}">Cancel</a>
        </form>
    </div>
</x-layout>
