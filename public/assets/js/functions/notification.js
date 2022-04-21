function addSuccess() {
    Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'Thêm bản ghi thành công',
        showConfirmButton: false,
        timer: 1500
    })
}

function sendSuccess() {

    Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'Gửi E-mail thành công',
        showConfirmButton: false,
        timer: 1500
    })
}

function confirmDelete() {
    Swal.fire({
        title: 'Bạn có chắc chắn muốn xóa bản ghi này?',
        text: "Bạn không thể hoàn tác hành động của mình!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Có! Hãy xóa nó.'
    })
        .then((result) => {
            return result
        })

}

function addError() {
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: 'Thêm bản ghi thất bại!',
        footer: '<a href="">Đi đến trang trợ giúp.</a>'
    })
}

function updateSuccess() {
    Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'Cập nhật bản ghi thành công',
        showConfirmButton: false,
        timer: 1500
    })
}

function updateError() {
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: 'Cập nhật bản ghi thất bại!',
        footer: '<a href="">Đi đến trang trợ giúp.</a>'
    })
}

function dropSuccess() {
    Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'Xóa bản ghi thành công',
        showConfirmButton: false,
        timer: 1500
    })
}

function dropError() {
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: 'Xóa bản ghi thất bại!',
        footer: '<a href="">Đi đến trang trợ giúp.</a>'
    })
}

function acceptSuccess() {
    Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'Duyệt thành công',
        showConfirmButton: false,
        timer: 1500
    })
}

function acceptError() {
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: 'Duyệt thất bại!',
        footer: '<a href="">Đi đến trang trợ giúp.</a>'
    })
}

function distributionSuccess() {
    Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'Phân bổ thành công',
        showConfirmButton: false,
        timer: 1500
    })
}

function distributionError() {
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: 'Phân bổ thất bại!',
        footer: '<a href="">Đi đến trang trợ giúp.</a>'
    })
}

function paySuccess() {
    Swal.fire({
        icon: 'info',
        title: 'Done!',
        text: 'Các khoản nợ đã được thanh toán.',
        footer: '<a href="{{route()}}">Xem chi tiết</a>'
    })
}

function recordExits(router) {
    Swal.fire({
        icon: 'info',
        title: 'Done!',
        text: 'Bản ghi này đã tồn tại.',
        footer: '<a href="'+router+'">Xem chi tiết</a>'
    })
}

function recordUsed() {
    Swal.fire({
        icon: 'info',
        title: 'Done!',
        text: 'Bản ghi này đang được sử dụng.',
        footer: '<a href="{{route()}}">Xem chi tiết</a>'
    })
}

function recordEmpty() {
    Swal.fire({
        icon: 'warning',
        title: 'Not exist!',
        text: 'Bản ghi không tồn tại.',
    })
}
