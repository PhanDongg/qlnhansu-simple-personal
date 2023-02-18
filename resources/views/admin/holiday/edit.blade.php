   <!-- Modal create category -->
   <div class="modal fade" id="edit-holiday" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
       <div class="modal-dialog nomal">
           <div class="modal-content">
               <form action="" id="form-update" method="put" role="form">
                   @csrf
                   <div class="modal-header">
                       <h5 class="modal-title " id="exampleModalLabel">Cập nhật ngày</h5>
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
                                   <input type="hidden" name="id" id="update-id">
                                   <div class="col-lg-12">
                                       <div class="form-group">
                                           <label for="">Tên</label>
                                           <select name="category_id" id="update-category" required
                                               class="form-control input-holiday  edit_category_id">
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
                                           <input type="text" required id="update-applicable-date"
                                               class="form-control input-holiday  edit_applicable_date"
                                                  placeholder="dd/mm/yyyy"
                                                  name="applicable_date">
                                       </div>
                                   </div>
                                   <div class="col-lg-12">
                                       <div class="form-group">
                                           <label for="">Chọn ngày kết thúc</label>
                                           <input type="text" id="update-end-date" required
                                               class="form-control input-holiday  edit_end_date"
                                                  placeholder="dd/mm/yyyy"
                                                  name="end_date">
                                           <small id="update-enddate-error" class="form-text text-danger "></small>
                                       </div>
                                   </div>
                               </div>
                           </div>
                           <div class="col-lg-6">
                               <div class="row">
                                   <div class="col-lg-12">
                                       <div class="form-group">
                                           <label for="">Ghi chú</label>
                                           <textarea name="note" id="update-note"  class="form-control input-holiday edit_note " cols="10"
                                               rows="3"></textarea>
                                       </div>
                                   </div>
                                   <div class="col-lg-12">
                                       <div class="form-group">
                                           <label>Trạng thái</label>
                                           <div class="custom-control custom-switch custom-control-lg mb-2">
                                               <input type="checkbox" value="1"
                                                   class="custom-control-input edit_status update-status"
                                                   id="edit-status" name="status" />
                                               <label class="custom-control-label" for="edit-status"></label>
                                           </div>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
                   <div class="modal-footer">
                       <button type="button" class="btn btn-secondary" id="btn-close-edit" data-bs-dismiss="modal">Đóng</button>
                       <button type="submit" class="btn btn-primary update-form-holiday" id="update-form-holiday">Cập nhật</button>
                   </div>
               </form>
           </div>
       </div>
   </div>
