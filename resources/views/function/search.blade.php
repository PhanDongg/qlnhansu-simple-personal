<script type="text/javascript">

$(document).ready(function() {
    let timeout = null;
    $('#search_name').keyup(function (e) {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            let query = $(this).val();
            let _token = $('input[name="_token"]').val();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                type: 'POST',
                url: '{{ route('searchAjax') }}',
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
                        option_list += '<option value="'+ element.name +'">'
                    });
                    // console.log(option_list)
                    $('#datalist-customer').html(option_list)
                }
            });
        }, 100);
    });
});
</script>
