function acceptSuccess() {
    Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'Thành công',
        text: 'Duyệt thành công',
        showConfirmButton: false,
        timer: 1500
    })
}

function acceptError() {
    Swal.fire({
        icon: 'error',
        title: 'Lỗi...',
        text: 'Duyệt thất bại!',
        footer: '<a href="">Đi đến trang trợ giúp.</a>',
        showConfirmButton: false,
        timer: 1500
    })
}

function addSuccess() {
    Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'Thành công',
        text: 'Thêm bản ghi Thành công!',
        showConfirmButton: false,
        timer: 1500
    })
}

function addError() {
    Swal.fire({
        icon: 'error',
        title: 'Lỗi...',
        text: 'Thêm bản ghi thất bại!',
        footer: '<a href="">Đi đến trang trợ giúp.</a>',
        showConfirmButton: false,
        timer: 1500
    })
}

function activeMailSuccess() {
    Swal.fire({
        title: 'Thành công',
        icon: 'info',
        text: "Đã kích hoạt trạng thái gửi thư điện thử \n Vui lòng không refresh lại trang!",
        showCloseButton: true,
        showCancelButton: true,
        focusConfirm: false,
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

function dropSuccess() {
    Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'Thành công',
        text: 'Xóa bản ghi thành công!',
        showConfirmButton: false,
        timer: 1500
    })
}

function dropError(link = "") {
    Swal.fire({
        icon: 'error',
        title: 'Lỗi...',
        text: 'Xóa bản ghi thất bại!',
        footer: '<a href="' + link + '">Đi đến trang trợ giúp.</a>'
    })
}

function distributionSuccess() {
    Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'Thành công',
        text: 'Phân bổ thành công!',
        showConfirmButton: false,
        timer: 1500
    })
}

function distributionError(link = "#") {
    Swal.fire({
        icon: 'error',
        title: 'Lỗi...',
        text: 'Phân bổ thất bại!',
        footer: '<a href="' + link + '">Đi đến trang trợ giúp.</a>',
        showConfirmButton: false,
        timer: 1500
    })
}

function infoEmpty() {
    Swal.fire({
        icon: 'warning',
        title: 'Lỗi...',
        text: 'Thông tin không tồn tại!',
        showConfirmButton: false,
        timer: 1500
    })
}

function notFound() {
    Swal.fire({
        icon: 'warning',
        title: 'Lỗi...',
        text: 'Bản ghi không còn tồn tại trong hệ thống.',
        showConfirmButton: false,
        timer: 1500
    })
}

function lostOfTitle() {
    Swal.fire({
        icon: 'warning',
        title: 'Lỗi...',
        text: 'Hãy nhập tiêu đề!',
        showConfirmButton: false,
        timer: 1500
    })
}
function recordExits(router) {
    Swal.fire({
        icon: 'info',
        title: 'Done!',
        text: 'Bản ghi này đã tồn tại.',
        footer: '<a href="' + router + '">Xem chi tiết</a>'
    })
}

function paySuccess(link = "#") {
    Swal.fire({
        icon: 'info',
        title: 'Xong!',
        text: 'Các khoản nợ đã được thanh toán!',
        footer: '<a href="' + link + '">Xem chi tiết</a>',
        showConfirmButton: false,
        timer: 1500
    })
}

function recordExits(link = "#") {
    Swal.fire({
        icon: 'info',
        title: 'Lỗi...',
        text: 'Bản ghi này đã tồn tại!',
        footer: '<a href="' + link + '">Xem chi tiết</a>',
        timer: 1500
    })
}

function recordUsed(link = "") {
    Swal.fire({
        icon: 'info',
        title: 'Lỗi...',
        text: 'Bản ghi này đang được sử dụng!',
        footer: '<a href="' + link + '">Xem chi tiết</a>',
        timer: 1500
    })
}

function recordEmpty() {
    Swal.fire({
        icon: 'warning',
        title: 'Lỗi...',
        text: 'Bản ghi không tồn tại!',
        timer: 1500
    })
}


function sendSuccess() {
    Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'Thành công',
        text: 'Gửi e-mail thành công!',
        showConfirmButton: false,
        timer: 1500
    })
}

function submitDelete(form) {
    Swal.fire({
        title: 'Bạn có chắc chắn muốn xóa bản ghi này?',
        text: "Bạn không thể hoàn tác hành động của mình!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Có! Hãy xóa nó!'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit()
        }
    })
}

function sendError(link = "") {
    Swal.fire({
        icon: 'error',
        title: 'Lỗi...',
        text: 'Gửi e-mail thất bại!',
        timer: 1500,
        footer: '<a href="' + link + '">Đi đến trang trợ giúp.</a>'
    })
}

function updateSuccess() {
    Swal.fire({
        position: 'center',
        icon: 'success',
        title: 'Thành công',
        text: 'Cập nhật bản ghi thành công!',
        showConfirmButton: false,
        timer: 1500
    })
}

function updateError(link = "") {
    Swal.fire({
        icon: 'error',
        title: 'Lỗi',
        text: 'Cập nhật bản ghi thất bại!',
        footer: '<a href="' + link + '">Đi đến trang trợ giúp.</a>',
        timer: 1500
    })
}



