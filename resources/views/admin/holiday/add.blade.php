   <!-- Modal create category -->
   <div class="modal fade" id="add-holiday" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

       <div class="modal-dialog nomal">
           <div class="modal-content">
               <form action="" data-url="{{ route('holiday.store') }}" id="form-add" method="post" role="form">
                   @csrf
                   <div class="modal-header">
                       <h5 class="modal-title" id="exampleModalLabel">Thêm ngày</h5>
                       <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                           <i class="fas fa-times"></i>
                       </button>

                   </div>
                   <div class="alert alert-danger print-error-msg" style="display:none">
                       <ul></ul>
                   </div>
                   <div class="modal-body">
                       <div class="row">
                           <div class="col-lg-6">
                               <div class="row">
                                   <div class="col-lg-12">
                                       <div class="form-group">
                                           <label for="">Tên</label>
                                           <select name="category_id" id="category_id" required
                                               class="form-control input-holiday category_id">
                                               <option value="">--Chọn danh mục--</option>
                                               @foreach ($category as $cate)
                                                   <option value="{{ $cate->id }}"
                                                       {{ old('category_id', request()->category_id) == $cate->id ? 'selected' : '' }}>
                                                       {{ $cate->name }}</option>
                                               @endforeach
                                           </select>
                                       </div>
                                   </div>
                                   <div class="col-lg-12">
                                       <div class="form-group">
                                           <label for="">Chọn ngày bắt đầu</label>
                                           <input autocomplete="off" type="text" id="applicable_date" required
                                               class="form-control input-holiday applicable_date"
                                                  placeholder="dd/mm/yyyy"
                                               name="applicable_date">
                                           <small id="applicabledate_error" class="form-text text-danger "></small>
                                       </div>
                                   </div>
                                   <div class="col-lg-12">
                                       <div class="form-group">
                                           <label for="">Chọn ngày kết thúc</label>
                                           <input autocomplete="off" type="text" id="end_date" required
                                               class="form-control input-holiday end_date"
                                                  placeholder="dd/mm/yyyy"
                                                  name="end_date">
                                           <small id="enddate_error" class="form-text text-danger "></small>
                                       </div>
                                   </div>
                               </div>
                           </div>
                           <div class="col-lg-6">
                               <div class="row">
                                   <div class="col-lg-12">
                                       <div class="form-group">
                                           <label for="">Ghi chú</label>
                                           <textarea name="note" id="note" class="form-control input-holiday note" cols="10" rows="3"></textarea>
                                       </div>
                                   </div>
                                   <div class="col-lg-12">
                                       <div class="form-group">
                                           <label>Trạng thái</label>
                                           <div class="custom-control custom-switch custom-control-lg mb-2">
                                               <input type="checkbox" class="custom-control-input status" value="1"
                                                   id="add-status" name="status" />
                                               <label class="custom-control-label" for="add-status"></label>
                                           </div>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
                   <div class="modal-footer">
                       <button type="button" class="btn btn-secondary" id="btn-close-add"
                           data-bs-dismiss="modal">Đóng</button>
                       <button type="submit" class="btn btn-primary" id="btn-submit-holiday">Thêm mới</button>
                   </div>
               </form>
           </div>
       </div>
   </div>
