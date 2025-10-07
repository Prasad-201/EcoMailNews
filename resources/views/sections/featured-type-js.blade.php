    <script>
        $(document).ready(function() {

            if($("#featured_type").val() == {{$featuredTypeSlugIds['blog']}}){
                $("#no-cover-image").prop("checked", "true");
                $("#no-cover-image").prop("value", "true");
                $(".cover-image-group").fadeOut();
            }
            else {
                $("#no-cover-image").prop("checked", false);
                $("#no-cover-image").prop("value", false);
                $(".cover-image-group").fadeIn();
            }

            $("#no-cover-image").change(function() {
                if(this.checked){
                    $("#no-cover-image").prop("value", "true");
                    $("#featured_type").val({{$featuredTypeSlugIds['blog']}}).trigger('change');
                    toastr.options = {
                        "positionClass": "toast-bottom-right",
                        "closeButton": true
                    };
                    toastr.warning("Featured type is set to Blog!");
                    $(".cover-image-group").fadeOut();
                }
                else{
                    $("#no-cover-image").prop("value", false);
                    if($("#featured_type").val() == {{$featuredTypeSlugIds['blog']}}){
                        $("#featured_type").val('').trigger('change');
                        toastr.options = {
                            "positionClass": "toast-bottom-right",
                            "closeButton": true
                        }
                        toastr.warning("Please choose a different featured level!");
                    }
                    $(".cover-image-group").fadeIn();
                }
            });

            $("#featured_type").change(function() {
                if($("#featured_type").val() == {{$featuredTypeSlugIds['blog']}}){
                    $("#no-cover-image").prop("checked", "true");
                    $("#no-cover-image").prop("value", "true");
                    $(".cover-image-group").fadeOut();
                }
                else {
                    $("#no-cover-image").prop("checked", false);
                    $("#no-cover-image").prop("value", false);
                    $(".cover-image-group").fadeIn();
                }
            });
        });
    </script>