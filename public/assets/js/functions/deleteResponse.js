function responseDelete(success_id, error_id, notification_id, response = [], modal = "", reason, record = 'name') {
    let success = ""
    let error = ""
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

    error_text = "<span>" + error.slice(0, error.length - 1) + ". " + reason + "</span>"
    success_text = "<span>" + success.slice(0, success.length - 1) + ".</span>"
    console.log(success_text)
    console.log(error.slice(0, error.length - 1))
    if (response.success.length > 0 && response.error.length > 0) {
        $(notification_id).html("<span>Xóa thành công:</span>" + success_text + " <br><span>Xóa không thành công:</span>" + error_text)
    }
    else {
        if (response.success.length > 0) {
            $(success_id).html("<span>Xóa thành công:</span>" + success_text)
        }
        if (response.error.length > 0) {
            $(error_id).html("<span>Xóa không thành công:</span> " + error_text)
        }
    }
    $(modal).modal('show')
}
