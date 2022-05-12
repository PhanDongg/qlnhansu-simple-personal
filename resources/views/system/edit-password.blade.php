<div class="modal fade" id="edit-password" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action=""  data-url="{{route('edit.password')}}" id="form-edit-password"  method="GET" role="form">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Thay đổi mật khẩu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="alert alert-danger print-error-msg" style="display:none">
                    <ul></ul>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Mật khẩu mới</label>
                        <input type="password" required id="name" class=" name form-control" name="password">
                    </div>
                    <div class="form-group">
                        <label for="">Nhập lại mật khẩu</label>
                        <input type="password" required id="name" class=" name form-control" name="confirm_password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="btn-close-add" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary btn-edit-password" >Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>
