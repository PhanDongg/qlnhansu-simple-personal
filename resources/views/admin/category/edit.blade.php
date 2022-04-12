 <!-- Modal -->
 <div class="modal fade" id="edit-category" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <div class="modal-dialog">
         <div class="modal-content">
             <form action="" id="form-update" method="post" role="form">
                 <div class="modal-header">
                     <h5 class="modal-title" id="exampleModalLabel">Cập nhật danh mục nghỉ lễ</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                         <i class="fas fa-times"></i>
                     </button>
                 </div>
                 <div class="modal-body">
                     <input type="hidden" name="id" id="id">
                     <div class="form-group">
                         <label for="">Tên danh mục </label>
                         <input type="text" value="" id="edit-name-category" class=" edit-name form-control" name="name">
                     </div>
                 </div>
                 <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                     <button type="submit" class="btn btn-primary">Cập nhật</button>
                 </div>
             </form>
         </div>
     </div>
 </div>
