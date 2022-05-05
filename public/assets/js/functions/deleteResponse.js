function responseDelete(success_id, error_id, notification_id, response = [], modal = "", reason, record = 'name', ids_id) {
    let success = ""
    let error = ""
    let ids = ""
    if (record == 'name') {
        response.success.map((element) => {
            success += " &nbsp;" + element.name + ","
        })
        response.error.map((element) => {
            error += " &nbsp " + element.name + ","
        })
    }
    else if (record == 'title') {
        response.success.map((element) => {
            success += " &nbsp;" + element.title + ", "
        })
        response.error.map((element) => {
            error += " &nbsp; " + element.title + ", "
        })
    }

    response.ids.map((element) => {
        ids += " &nbsp; " + element + ","
    })

    error_text = "<span>" + error.slice(0, error.length - 1) + ". " + reason + "</span>"
    success_text = "<span>" + success.slice(0, success.length - 1) + ".</span>"
    ids_text = "<span>" + ids.slice(1, ids.length - 1) + ".</span>"
    console.log(ids_text)
    if (response.success.length > 0 && response.error.length > 0 && response.ids.length > 0) {
        $(notification_id).html("<span>Xóa thành công:</span>" + success_text + " <br><span>Xóa không thành công:</span>" + error_text + '<br><span>Các bản ghi không tồn tại (id):</span>' + ids_text)
    }
    else {
        if (response.success.length > 0) {
            $(success_id).html("<span>Xóa thành công:</span>" + success_text)
        }
        if (response.error.length > 0) {
            $(error_id).html("<span>Xóa không thành công:</span> " + error_text)
        }
        if (response.ids.length > 0) {
            $(ids_id).html('<span>Các bản ghi không tồn tại (id)</span>' + ids_text)
        }
    }
    $(modal).modal('show')
}
