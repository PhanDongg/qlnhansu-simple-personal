<script type="text/javascript">
    $(document).ready(function() {
        $('.submit_delete').click(function (e) {
            e.preventDefault();
            var form = $(this).closest("form");
            Swal.fire({
            title: 'Bạn có chắc chắn muốn xóa bản ghi này?',
            text: "Bạn không thể hoàn tác hành động của mình!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Có! Hãy xóa nó.'
            }).then((result) => {
            if (result.isConfirmed) {
                form.submit()
            }
            })
        });
    });
</script>
