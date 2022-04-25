function checkAll() {
    var isCheckedAll = $(this).prop('checked');
    // console.log(isCheckedAll)
    checkboxItem.prop('checked', isCheckedAll);
    // thay đổi thuộc tính checked của các checkbox item thành đang check
}

function itemChange() {
    var isCheckedAll = checkboxItem.length === $('input[name="options[]"]:checked').length
    // so sánh số lượng item đang được check và số lượng item (bản ghi)
    // nếu số lượng bằng nhau thì isCheckAll = true || false
    checkboxAll.prop('checked', isCheckedAll);
}
