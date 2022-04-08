<script type="text/javascript">

$(document).ready(function() {
    let timeout = null;
    $('#search_title').keyup(function (e) {
        // console.log(123)
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            let query = $(this).val();
            console.log(query)
            let _token = $('input[name="_token"]').val();
            console.log($('input[name="_token"]'))
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                type: 'POST',
                url: '{{ route('mailSearchAjax') }}',
                dataType: 'text',
                data: {
                    _token:_token,
                    query:query,
                },
                success: function (response) {
                    const result = JSON.parse(response)
                    // convert JSON to javascript object
                    // console.log(response)
                    let option_list = "";
                    result.map(element => {
                        option_list += '<option value="'+ element.title +'">'
                    });
                    // console.log(option_list)
                    $('#datalist-title').html(option_list)
                }
            });
        }, 100);
    });
});
</script>
