@extends('layout')
@section('title','Post a listing')
@section('content')
<section class="panel"><h1>Post a listing</h1>@include('errors-list')
<form action="{{ route('listings.store') }}" method="post" enctype="multipart/form-data">@csrf<div class="formgrid">
<label>Product or service<select class="field" name="type">@foreach(['Product','Service'] as $value)<option @selected(old('type')===$value)>{{ $value }}</option>@endforeach</select></label>
<label>Name<input class="field" name="name" maxlength="150" value="{{ old('name') }}" required></label>
<label class="wide">Details<textarea class="field" name="detail" rows="4" maxlength="10000" required>{{ old('detail') }}</textarea></label>
<label>Category<select class="field" name="category" id="category" required><option value="" disabled @selected(!old('category'))>Choose a category</option>@foreach(config('market') as $category=>$values)<option @selected(old('category')===$category)>{{ $category }}</option>@endforeach</select></label>
<label>Subcategory<select class="field" name="subcategory" id="subcategory" required><option value="">Choose subcategory</option></select></label>
@foreach(['country','state','city','area'] as $field)<label>{{ ucfirst($field) }}<input class="field" name="{{ $field }}" value="{{ old($field,$field==='country'?'India':'') }}" maxlength="100" required></label>@endforeach
<label>Price (₹)<input class="field" name="price" type="number" step="0.01" min="0" max="9999999999.99" required value="{{ old('price') }}"></label>
<label>Photo (optional, up to 5 MB)<input class="field" name="photo" type="file" accept="image/jpeg,image/png,image/webp"></label>
</div><button class="button">Publish listing</button></form></section>
<script>
const categories = {{ Illuminate\Support\Js::from(config('market')) }};
const category = document.getElementById('category'), sub = document.getElementById('subcategory');
function updateSubcategory(value) {
    sub.disabled = !category.value;
    const prompt = new Option(sub.disabled ? 'Choose a category first' : 'Choose a subcategory', '');
    prompt.disabled = true;
    sub.replaceChildren(prompt);
    for (const label of categories[category.value] || []) sub.add(new Option(label, label));
    sub.value = (categories[category.value] || []).includes(value) ? value : '';
}
category.addEventListener('change',()=>updateSubcategory(''));
updateSubcategory({{ Illuminate\Support\Js::from(old('subcategory')) }});
</script>@endsection
