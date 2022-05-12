<!-- The Modal -->
<div class="modal" id="myModal" data-backdrop="true" data-keyboard="false" aria-labelledby="myModalLabel" aria-hidden="true" >
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Thông báo:</h4>
                <button type="button" class="close" onclick="location.reload()" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body response">
                    <div class="response__body ">
                        <div class="response__body__error" id="response-error"></div>
                        <div class="response__body__success" id="response-success"></div>
                        <div class="response__body__error" id="response-ids"></div>
                        <div class="response__body__noty" id="response-noty"> </div>
                    </div>
            </div>
            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" onclick="location.reload()" >Close</button>
            </div>
        </div>
    </div>
</div>
