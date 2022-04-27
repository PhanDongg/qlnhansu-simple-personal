function responseDelete(success_id, error_id, notification_id, response = [], modal = "", reason, record = 'name') {
    let success = ""
    let error = ""
    if (record == 'name') {
        response.success.map((element) => {
            success += "<span>" + element.name + "</span> &nbsp;"
        })
        response.error.map((element) => {
            error += "<span>" + element.name + "</span> &nbsp;"
        })
    }
    else if (record == 'title') {
        response.success.map((element) => {
            success += "<span>" + element.title + "</span> &nbsp;"
        })
        response.error.map((element) => {
            error += "<span>" + element.title + "</span> &nbsp;"
        })
    }

    error += "<span>" + reason + "</span>"

    if (response.success.length > 0 && response.error.length > 0) {
        console.log(success + error)
        $(notification_id).html("<span>Xóa thành công</span> &nbsp;" + success + " <br><span>Xóa không thành công</span> &nbsp;" + error)
    }
    else {
        if (response.success.length > 0) {
            $(success_id).html("<span>Xóa thành công</span> <br>" + success)
        }
        if (response.error.length > 0) {
            $(error_id).html("<span>Xóa không thành công</span> <br>" + error)
        }
    }
    $(modal).modal('show')
}
