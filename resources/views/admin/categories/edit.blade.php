<div class="container-fluid">
	<div id="msg"></div>
	
	<form action="" id="edit_category">	
        @method('PUT')
        @csrf
		<input type="hidden" name="id" value="{{$category->id}}" data-id="{{$category->id}}">
		<div class="form-group">
			<label for="name">Name</label>
			<input type="text" name="name" id="name" class="form-control" value="{{$category->name}}" required>
		</div>
        <div class="form-group">
            <label for="parent_id" class="control-label">Parent Category</label>
            <select name="parent_id" id="parent_id" class="form-control form-control-sm select2" >
                <option value="0">Make this a root category</option>

                @foreach ($allCategories as $parentOption)
                    <option value="{{$parentOption->id}}">{{$parentOption->name}}</option>
                @endforeach

            </select>
        </div>
		<div class="form-group">
			<label for="description">Description</label>
			<input type="text" name="description" id="description" class="form-control" value="{{$category->description}}" required  autocomplete="off">
		</div>
		<div class="form-group">
			<label for="short_description">Short Description</label>
			<input type="text" name="short_description" id="short_description" class="form-control" value="{{$category->short_description}}" required  autocomplete="off">
		</div>
		<div class="form-group">
			<label for="" class="control-label">Avatar</label>
			<div class="custom-file">
              <input type="file" class="custom-file-input rounded-circle" id="customFile" name="img" onchange="displayImg(this,$(this))">
              <label class="custom-file-label" for="customFile">Choose file</label>
            </div>
		</div>
		<div class="form-group d-flex justify-content-center">
			<img src="{{$category->avatar ? asset('storage'.$category->avatar) : asset('images/no-image.jpg') }}" alt="" id="cimg" class="img-fluid img-thumbnail">
		</div>
		

	</form>
</div>
<style>
	img#cimg{
		height: 15vh;
		width: 15vh;
		object-fit: cover;
		border-radius: 100% 100%;
	}
</style>
<script>
	function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
	$('#edit_category').submit(function(e){
		e.preventDefault();
		start_load();
        var url = '{{route("admin.categories.update", ":id")}}';
        url = url.replace(':id', {{ $category->id }});
		$.ajax({
			url:url,
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'PUT',
			success:function(resp){
				if(resp ==1){
					alert_toast("Data successfully saved",'success')
					setTimeout(function(){
						location.reload()
					},1500)
				}else{
					$('#msg').html('<div class="alert alert-danger">Something went wrong.</div>')
					end_load()
				}
			}
		})
	})

</script>