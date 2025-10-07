@extends('admin.layouts.body', ['title' => 'New User', 'page'=> 'new_user'])
@section('content')
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body">
				<form action="" id="manage_user">
                    @csrf
					<input type="hidden" name="id" value="">
					<div class="row">
						<div class="col-md-6 border-right">
							<div class="form-group">
								<label for="" class="control-label">First Name</label>
								<input type="text" name="firstname" class="form-control form-control-sm" required value="">
							</div>
							<div class="form-group">
								<label for="" class="control-label">Last Name</label>
								<input type="text" name="lastname" class="form-control form-control-sm" required value="">
							</div>
							<div class="form-group">
								<label for="title" class="control-label">Title</label>
								<input type="text" name="title" class="form-control form-control-sm" value="">
							</div>
                            <div class="form-group">
                                <label for="description" class="control-label">Description</label>
                                <textarea name="description" id="description" cols="30" rows="6" class="form-control form-control-sm"></textarea>
                            </div>
							<div class="form-group">
								<label for="" class="control-label">Avatar</label>
								<div class="custom-file">
                                    <input type="file" class="custom-file-input" id="customFile" name="img" onchange="displayImg(this,$(this))">
                                    <label class="custom-file-label" for="customFile">Choose file</label>
                                </div>
							</div>
							<div class="form-group d-flex justify-content-center align-items-center">
								<img src="" alt="Avatar" id="cimg" class="img-fluid img-thumbnail ">
							</div>
						</div>
						<div class="col-md-6">
							
							<div class="form-group">
								<label class="control-label">Email</label>
								<input type="email" class="form-control form-control-sm" name="email" required value="">
								<small id="#msg"></small>
							</div>
							<div class="form-group">
								<label class="control-label">Role</label>
								<select class="form-select" aria-label="User role options" name="role" required>
                                    <option value="">Select Role</option>
                                    <option value="1">Admin</option>
                                    <option value="2">Author</option>
                                    <option value="3">Reader</option>
                                </select>
							</div>
							<div class="form-group writes_on_wrapper">
								<label class="control-label">Writes On</label>
								<input type="text" class="form-control form-control-sm" name="writes_on" value="">
							</div>
							<div class="form-group">
								<label class="control-label">Facebook</label>
								<input type="text" class="form-control form-control-sm" name="facebook" value="">
							</div>
							<div class="form-group">
								<label class="control-label">Twitter</label>
								<input type="text" class="form-control form-control-sm" name="twitter" value="">
							</div>
							<div class="form-group">
								<label class="control-label">Instagram</label>
								<input type="text" class="form-control form-control-sm" name="instagram" value="">
							</div>
							<div class="form-group">
								<label class="control-label">Linkedin</label>
								<input type="text" class="form-control form-control-sm" name="linkedin" value="">
							</div>
							<div class="form-group">
								<label class="control-label">Password</label>
                                <br>
								<input type="password" class="form-control form-control-sm" name="password" required>
								<small id="pass_note" data-status=''></small>
							</div>
							<div class="form-group">
								<label class="label control-label">Confirm Password</label>
								<input type="password" class="form-control form-control-sm" name="password_confirmation" required>
								<small id="pass_match" data-status=''></small>
							</div>
						</div>
					</div>
					<hr>
					<div class="col-lg-12 text-right justify-content-center d-flex">
						<button class="btn btn-primary mr-2">Save</button>
						<button class="btn btn-secondary" type="button" onclick="location.href = '{{route('admin.users.index')}}'">Cancel</button>
					</div>
				</form>
			</div>
		</div>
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
        $(document).ready(function () {
            showHideWritesOn();
        });
		$('[name="password"],[name="password_confirmation"]').keyup(function(){
			var pass = $('[name="password"]').val()
			var password_confirmation = $('[name="password_confirmation"]').val()
			if(password_confirmation == '' ||pass == ''){
				$('#pass_match').attr('data-status','')
			}else{
				if(password_confirmation == pass){
					$('#pass_match').attr('data-status','1').html('<i class="text-success">Password Matched.</i>')
				}else{
					$('#pass_match').attr('data-status','2').html('<i class="text-danger">Password does not match.</i>')
				}
			}
		})
		function displayImg(input,_this) {
				if (input.files && input.files[0]) {
						var reader = new FileReader();
						reader.onload = function (e) {
							$('#cimg').attr('src', e.target.result);
						}

						reader.readAsDataURL(input.files[0]);
				}
		}
        $('[name="role"]').change(function() {
            showHideWritesOn();
        });
        function showHideWritesOn() {
            if($('[name="role"]').val() == 2) {
                $('.writes_on_wrapper').fadeIn();
            }
            else {
                $('.writes_on_wrapper').fadeOut();
            }
        }
		$('#manage_user').submit(function(e){
			e.preventDefault()
			$('input').removeClass("border-danger")
			start_load()
			$('#msg').html('')
			if($('[name="password"]').val() != '' && $('[name="password_confirmation"]').val() != ''){
				if($('#pass_match').attr('data-status') != 1){
					if($("[name='password']").val() !=''){
						$('[name="password"],[name="password_confirmation"]').addClass("border-danger")
						end_load()
						return false;
					}
				}
			}
			$.ajax({
				url:'{{route("admin.users.store")}}',
				data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST',
				success:function(resp){
					if(resp == 1){
						alert_toast('Data successfully saved.',"success");
						setTimeout(function(){
							location.replace('{{route("admin.users.index")}}')
						},750)
					}else if(resp == 2){
						$('#msg').html("<div class='alert alert-danger'>Email already exist.</div>");
						$('[name="email"]').addClass("border-danger")
						end_load()
					}
				},
                error:function(err) {
                    console.log(err);
                }
			})
		})
	</script>
@endsection