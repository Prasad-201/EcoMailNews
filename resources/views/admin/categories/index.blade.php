@extends('admin.layouts.body', ['title' => 'Categories', 'page'=> 'categories'])
@section('content')

	<div class="col-lg-12">
		<div class="row">
			<div class="col-md-4">
				<div class="card card-solid">
					<div class="card-header">
						<b>Category Form</b>
					</div>
					<div class="card-body">
						<div class="container">
							<form action="" id="manage_category" >
								@csrf
                                <input type="hidden" id="is_root" name="is_root" value="1">
								<div id="msg"></div>
                                <div class="form-group">
                                    <label for="category" class="control-label">Add Root Category</label>
                                    <input type="text" name="name" class="form-control form-control-sm" required>
                                </div>
							</form>
						</div>
					</div>
					<div class="card-footer">
						<div class="pull-right d-flex w-100 justify-content-end">
						<button class="btn btn-sm btn-primary bg-gradient-primary mx-1" form="manage_category">Save</button>
						<button class="btn btn-sm btn-secondary bg-gradient-secondary mx-1" form="manage_category" type="reset">Cancel</button>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-8">
				<div class="card card-outline card-primary">
					<div class="card-header">
						<b>Categories</b>
						<div class="card-tools">
							<button class="btn btn-sm bbtn-success bg-gradient-success" form="save_order">Save Order</button>
						</div>
					</div>
					<div class="card-body">
						<div class="container-fluid">
							<form id="save_order">
								@csrf
                            @if($rootCategories->isNotEmpty())
                            
                                @include('admin.sections.subcategories', ['categories' => $rootCategories, 'level' => 0])
                                
                            @endif
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script>
		$(document).ready(function(){
			$('.ul-sort').sortable()
		})
		$('#manage_category').on('reset',function(){
			$('#manage_category input:hidden').val('')
		})

		$('#manage_category').submit(function(e){
			e.preventDefault()
			$('#msg').html('')
			start_load()
			$.ajax({
				url:'{{route("admin.categories.store")}}',
				method:'POST',
				data:$(this).serialize(),
				error:err=>{
					console.log(err)
					alert_toast("An Error Occured.","error");
					end_load()
				},
				success:function(resp){
					if(resp.message){
						alert_toast(resp.message,"success");
						setTimeout(function(){
							location.reload();
						},1500)
					}else if(resp == 2){
						$('#msg').html("<div class='alert alert-danger'>Category already Exist.</div>")
						end_load();
					}
				}
			})
		})

		$('#save_order').submit(function(e){
			e.preventDefault()
			start_load()
			$.ajax({
				url:'{{route("admin.categories.order.store")}}',
				method:'POST',
				data:$(this).serialize(),
				error:err=>{
					console.log(err)
					alert_toast("An Error Occured.","error");
					end_load()
				},
				success:function(resp){
					if(resp == 1){
						alert_toast("Data successfully saved.","success");
						setTimeout(function(){
							end_load()
						},1500)
					}
				}
			})
		})
        
		$('.add_subcategory').click(function(){
            $(this).parent().children('.new_subcategory_input:first').removeClass('d-none');
            $(this).parent().children('.add_subcategory_cancel').removeClass('d-none');
            $(this).parent().children('.add_subcategory').addClass('d-none');
		})
        
		$('.add_subcategory_cancel').click(function(){
            $(this).parent().children('.new_subcategory_input:first').addClass('d-none');
            $(this).parent().children('.add_subcategory_cancel').addClass('d-none');
            $(this).parent().children('.add_subcategory').removeClass('d-none');
		})

        $('.category_settings').click(function(){
            var parentId = $(this).parent().parent().parent().data('id');
            let url = '{{route("admin.categories.edit", ":id")}}';
            url = url.replace(':id', $(this).data('id'));
            uni_modal('Edit Category', url, '', 'category_settings', parentId);

        })

        $('.new_subcategory_input').keypress(function (e) {
            if (e.which == 13) {
                let newSubcategoryName = $(this).val();
                let parentId = $(this).data('parent-id');
                start_load()
                $.ajax({
                    url:'{{route("admin.categories.store")}}',
                    type:'POST',
                    data:{
                        _token: '{{ csrf_token() }}', 
                        parent_id: parentId,
                        name: newSubcategoryName,
                    },
                    success:function(resp){
                        alert_toast(resp.message,'success')
                        setTimeout(function(){
                            location.reload()
                        },1500)
                    },
                    error:function(xhr){
                        end_load();
                        toastr.options = {
                            "positionClass": "toast-bottom-right",
                            "closeButton": true
                        };
                        toastr.warning(xhr.responseJSON.error);
                        $(".cover-image-group").fadeOut();
                        return;
                    }
                })

                return false;
            }
        });
        
		$('.remove_category').click(function(){
    		_conf("Every post from this category and its child categories will be moved to the default category.","delete_category",[$(this).attr('data-id')])
		})

	    function delete_category($id){
			start_load()
			$.ajax({
				url:'{{route("admin.categories.destroy")}}',
				type:'DELETE',
				data:{_token: '{{ csrf_token() }}', id:$id},
				success:function(resp){
                    alert_toast(resp.success,'success')
                    setTimeout(function(){
                        location.reload()
                    },1500)
				},
                error:function(xhr){
                    end_load();
                    toastr.options = {
                        "positionClass": "toast-bottom-right",
                        "closeButton": true
                    };
                    toastr.warning(xhr.responseJSON.error);
                    $(".cover-image-group").fadeOut();
                    return;
                }
			})
		}

        function processParentDropdown($parentId) {
            $('.select2').select2({
                placeholder:"Please select here",
                width: "100%"
            });
            $('#parent_id').val($parentId).trigger('change')
        }
	</script>
	<style>
		.edit_category,.remove_category,.add_subcategory,.add_subcategory_cancel,.category_settings{
			cursor: pointer;
		}
		.tree li i.fa.fa-bars{
			cursor: move !important;
		}
		.tree {
			min-height:20px;
			padding:19px;
			margin-bottom:20px;
			background-color:#fbfbfb;
			border:1px solid #999;
			-webkit-border-radius:4px;
			-moz-border-radius:4px;
			border-radius:4px;
			-webkit-box-shadow:inset 0 1px 1px rgba(0, 0, 0, 0.05);
			-moz-box-shadow:inset 0 1px 1px rgba(0, 0, 0, 0.05);
			box-shadow:inset 0 1px 1px rgba(0, 0, 0, 0.05)
	}
	.tree li {
			list-style-type:none;
			margin:0;
			padding:10px 5px 0 5px;
			position:relative
	}
	.tree li::before, .tree li::after {
			content:'';
			left:-20px;
			position:absolute;
			right:auto
	}
	.tree li::before {
			border-left:1px solid #999;
			bottom:50px;
			height:100%;
			top:0;
			width:1px
	}
	.tree li::after {
			border-top:1px solid #999;
			height:20px;
			top:25px;
			width:25px
	}
	.tree li span:not(.glyphicon) {
			-moz-border-radius:5px;
			-webkit-border-radius:5px;
			border-radius:5px;
			display:inline-block;
			padding:4px 9px;
			text-decoration:none
	}
	.tree li.parent_li>span:not(.glyphicon) {
			cursor:pointer
	}
	.tree>ul>li::before, .tree>ul>li::after {
			border:0
	}
	.tree li:last-child::before {
			height:30px
	}
	.tree li.parent_li>span:not(.glyphicon):hover, .tree li.parent_li>span:not(.glyphicon):hover+ul li span:not(.glyphicon) {
			background:#eee;
			border:1px solid #999;
			padding:3px 8px;
			color:#000
	}
	</style>

@endsection