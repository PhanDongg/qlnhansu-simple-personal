function searchAjax(url, token, query, selector = 'name') {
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
                console.log(123)
                console.log(response)
                const result = JSON.parse(response)
                console.log(url)
                // convert JSON to javascript object
                // console.log(response)
                let option_list = "";
                result.map(element => {
                    if (selector == 'title') {
                        console.log(123)
                        option_list += '<option value="' + element.title + '">'
                    }
                    else {
                        option_list += '<option value="' + element.name + '">'
                    }
                });
                // console.log(option_list)
                $('#datalist').html(option_list)
            }
        }
    });
}
