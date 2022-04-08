
<label for="">Tiêu đề</label><br>
<input type="text" class="orderby form-control" list="datalist-title" name="search_title" id="search_title"
value="{{ old('search_title',request()->search_title) }}"
placeholder="Nhập tiêu đề thông báo">
<datalist id="datalist-title">
</datalist>

