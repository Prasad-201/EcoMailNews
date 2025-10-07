<div class="container-fluid">
	<div id="msg"></div>
	
	<form action="" id="manage-user">	
        @method('PUT')
        @csrf
		<input type="hidden" name="id" value="{{$user->id}}">
		<div class="form-group">
			<label for="name">First Name</label>
			<input type="text" name="firstname" id="firstname" class="form-control" value="{{$user->firstname}}" required>
		</div>
		<div class="form-group">
			<label for="name">Last Name</label>
			<input type="text" name="lastname" id="lastname" class="form-control" value="{{$user->lastname}}" required>
		</div>
		<div class="form-group">
			<label for="email">Email</label>
			<input type="text" name="email" id="email" class="form-control" value="{{$user->email}}" required  autocomplete="off">
		</div>
		<div class="form-group">
			<label for="title">Title</label>
			<input type="text" name="title" id="title" class="form-control" value="{{$user->title}}" required  autocomplete="off">
		</div>
        <div class="form-group writes_on_wrapper">
            <label class="control-label">Writes On</label>
            <input type="text" class="form-control form-control-sm" name="writes_on" value="{{ $user->writes_on }}">
        </div>
		<div class="form-group">
			<label for="description">Description</label>
			<input type="text" name="description" id="description" class="form-control" value="{{$user->description}}" required  autocomplete="off">
		</div>
		<div class="form-group">
			<label for="facebook">Facebook</label>
			<input type="text" name="facebook" id="facebook" class="form-control" value="{{$user->facebook}}" required  autocomplete="off">
		</div>
		<div class="form-group">
			<label for="twitter">Twitter</label>
			<input type="text" name="twitter" id="twitter" class="form-control" value="{{$user->twitter}}" required  autocomplete="off">
		</div>
		<div class="form-group">
			<label for="instagram">Instagram</label>
			<input type="text" name="instagram" id="instagram" class="form-control" value="{{$user->instagram}}" required  autocomplete="off">
		</div>
		<div class="form-group">
			<label for="linkedin">Linkedin</label>
			<input type="text" name="linkedin" id="linkedin" class="form-control" value="{{$user->linkedin}}" required  autocomplete="off">
		</div>
		<div class="form-group">
			<label for="password">Password</label>
			<input type="password" name="password" id="password" class="form-control" value="" autocomplete="off">
			<small><i>Leave this blank if you dont want to change the password.</i></small>
		</div>
		<div class="form-group">
			<label for="password_confirmation">Confirm Password</label>
			<input type="password" name="password_confirmation" id="password_confirmation" class="form-control" value="" autocomplete="off">
		</div>
		<div class="form-group">
			<label for="" class="control-label">Avatar</label>
			<div class="custom-file">
              <input type="file" class="custom-file-input rounded-circle" id="customFile" name="img" onchange="displayImg(this,$(this))">
              <label class="custom-file-label" for="customFile">Choose file</label>
            </div>
		</div>
		<div class="form-group d-flex justify-content-center">
			<img src="{{asset('storage'.$user->avatar)}}" alt="" id="cimg" class="img-fluid img-thumbnail">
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
	$('#manage-user').submit(function(e){
		e.preventDefault();
		start_load();
        var url = '{{route("author.profile.update", ":id")}}';
        url = url.replace(':id', '{{auth()->user()->slug}}');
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