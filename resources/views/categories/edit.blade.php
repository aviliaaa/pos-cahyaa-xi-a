<h3> Form Edit Category </h3>
<form action="{{ route('category.update', $dataeditcategory->categorie_id) }}" method="POST">
    {{ csrf_field() }}
    @method('PUT')
    <label> Nama: </label>
    <input type="text" name="name" value="{{$dataeditcategory->name}}" requiered>
    <br>
    <label> Deskripsi: </label>
    <textarea name="description">{{$dataeditcategory->description}}</textarea>
    <br>
    <button type="submit"> update </button>
</form>