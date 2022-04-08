<label for="">Tên khách hàng</label><br>
<input type="text" class="orderby form-control" list="datalist-customer" value="{{ old('search_name',request()->search_name) }}" id="search_name" name="search_name"placeholder="Nhập tên khách hàng">
<datalist id="datalist-customer">
</datalist>
