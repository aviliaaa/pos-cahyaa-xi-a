<h3> Form Edit Customers </h3>
<form action="{{ route('customers.update', $dataeditcustomers->customer_id) }}" method="POST">
    {{ csrf_field() }}
    @method('PUT')
    <label> Customers Name : </label>
    <input type="text" name="name" value="{{$dataeditcustomers->name}}" requiered>
    <br>
    <label> Phone : </label>
    <textarea name="phone">{{$dataeditcustomers->phone}}</textarea>
    <br>
    <label> Address : </label>
    <textarea name="address">{{$dataeditcustomers->address}}</textarea>
    <br>
    <button type="submit"> update </button>
</form>