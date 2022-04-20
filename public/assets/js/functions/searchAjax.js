function searchAjax(url, token, query, selector = 'name', dataList = "#datalist") {
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: 'POST',
        url: url,
        dataType: 'text',
        data: {
            _token: token,
            query: query,
        },
        success: function (response) {
            if (response) {
                // console.log(123)
                console.log(response)
                const result = JSON.parse(response)
                console.log(url)
                // convert JSON to javascript object
                // console.log(response)
                let option_list = "";
                result.map(element => {
                    // console.log(element)
                    if (selector == 'title') {
                        console.log(123)
                        option_list += '<option value="' + element.title + '">'
                    }
                    if (selector == 'name') {
                        option_list += '<option value="' + element.name + '">'
                    }
                    if (selector == 'select') {
                        option_list += '<option value="' + element.id + '">' + element.name + '</option>'
                    }

                });
                // console.log(option_list)
                $(dataList).html(option_list)
            }
        }
    });
}
