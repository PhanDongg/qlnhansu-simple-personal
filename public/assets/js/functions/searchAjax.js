function searchAjax(url, token, query, selector = 'name', dataList = "#datalist", file = null) {
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: 'POST',
        url: url,
        dataType: 'text',
        data: {
            _token: token,
            file: file,
            query: query,
        },
        success: function (response) {
            if (response) {
                const result = JSON.parse(response)
                // convert JSON to javascript object
                let option_list = "";
                result.map(element => {
                    if (selector == 'title') {
                        option_list += '<option value="' + element.title + '">'
                    }
                    if (selector == 'name') {
                        option_list += '<option value="' + element.name + '">'
                    }
                    if (selector == 'select') {
                        option_list += '<option value="' + element.id + '">' + element.name + '</option>'
                    }
                    console.log(123)
                });
                $(dataList).html(option_list)
            }
        }
    });
}
