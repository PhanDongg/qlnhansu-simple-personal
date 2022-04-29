<div class="modal fade" id="modal-category" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="" data-url="{{route('category.store')}}" id="form-add-category" method="post" role="form">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Thêm danh mục nghỉ lễ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="alert alert-danger print-error-msg" style="display:none">
                    <ul></ul>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Tên danh mục a</label>
                        <input type="text" required id="name" class=" name form-control" name="name">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="btn-close-add" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary btn-submit-category" id="btn-submit-category">Thêm mới</button>
                </div>
            </form>
        </div>
    </div>
</div>
