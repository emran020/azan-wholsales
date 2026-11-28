<style>
    .product-highlight,
    .product-highlight > th {
        background-color: #fff3cd !important;
    }
</style>
<div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                    onclick="window.print();">
                    <i class="fa fa-print"></i> Print </button>
                <h4 class="modal-title" id="myModalLabel">Product Details</h4>
            </div>
            <div class="modal-body">

                <span id="product_details_content"></span>


                <script type="text/javascript">
                    $(document).ready(function() {
                        $('.tip').tooltip();
                    });
                </script>
            </div>
        </div>
    </div>
</div>
<script>
    var lastProductId = null;

    function productDetails(productId, element) {
        if (element) {
            var $row = $(element).closest('tr');
            if ($row.length) {
                lastProductId = $row.attr('id');
            }
        } else {
            lastProductId = null;
        }

        $.ajax({
                url: '{{ route('admin.products.show', ':ID') }}'.replace(':ID', productId),
                type: 'GET',
                data: {
                    id: productId
                },

            })

            .done(function(data) {
                $("#product_details_content").html(data.html);
                $('#modalDetails').modal('show');
            })
            .fail(function(jqXHR, ajaxOptions, thrownError) {
                alert("server not responding....");
            })
    }

    $(document).on('hidden.bs.modal', '#modalDetails', function() {
        $('.product-highlight').removeClass('product-highlight');
        if (lastProductId) {
            var rowId = lastProductId;
            lastProductId = null;
            setTimeout(function() {
                var $row = $('#' + rowId);
                if ($row.length) {
                    var rowTop = $row.offset().top - 80;
                    window.scrollTo(0, rowTop);
                    $row.addClass('product-highlight');
                }
            }, 100);
        }
    });
</script>
