@extends('admin.layouts.body', ['title' => 'Edit User', 'page'=> 'edit_user'])
@section('content')
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body">
				<form action="" id="manage_user">
                    @csrf
                    @method('PUT')
					<input type="hidden" name="id" value="{{$user->id}}">
					<div class="row">
						<div class="col-md-6 border-right">
							<div class="form-group">
								<label for="" class="control-label">First Name</label>
								<input type="text" name="firstname" class="form-control form-control-sm" required value="{{$user->firstname}}">
							</div>
							<div class="form-group">
								<label for="" class="control-label">Last Name</label>
								<input type="text" name="lastname" class="form-control form-control-sm" required value="{{$user->lastname}}">
							</div>
							<div class="form-group">
								<label for="title" class="control-label">Title</label>
								<input type="text" name="title" class="form-control form-control-sm" value="{{$user->title}}">
							</div>
                            <div class="form-group">
                                <label for="description" class="control-label">Description</label>
                                <textarea name="description" id="description" cols="30" rows="6" class="form-control form-control-sm">{{$user->description}}</textarea>
                            </div>
							<div class="form-group">
								<label for="" class="control-label">Avatar</label>
								<div class="custom-file">
														<input type="file" class="custom-file-input" id="customFile" name="img" onchange="displayImg(this,$(this))">
														<label class="custom-file-label" for="customFile">Choose file</label>
													</div>
							</div>
							<div class="form-group d-flex justify-content-center align-items-center">
								<img src="{{url('/') . '/storage' . $user->avatar}}" alt="Avatar" id="cimg" class="img-fluid img-thumbnail ">
							</div>
						</div>
						<div class="col-md-6">
							
							<div class="form-group">
								<label class="control-label">Email</label>
								<input type="email" class="form-control form-control-sm" name="email" required value="{{$user->email}}">
								<small id="#msg"></small>
							</div>
							<div class="form-group">
								<label class="control-label">Role</label>
								<select class="form-select" aria-label="User role options" name="role" required>
                                    <option value="">Select Role</option>
                                    <option value="1" {{$user->type == 1 ? 'selected' : ''}}>Admin</option>
                                    <option value="2" {{$user->type == 2 ? 'selected' : ''}}>Author</option>
                                    <option value="3" {{$user->type == 3 ? 'selected' : ''}}>Reader</option>
                                </select>
							</div>
							<div class="form-group writes_on_wrapper">
								<label class="control-label">Writes On</label>
								<input type="text" class="form-control form-control-sm" name="writes_on" value="{{ $user->writes_on }}">
							</div>
							<div class="form-group">
								<label class="control-label">Facebook</label>
								<input type="text" class="form-control form-control-sm" name="facebook" value="{{$user->facebook}}">
							</div>
							<div class="form-group">
								<label class="control-label">Twitter</label>
								<input type="text" class="form-control form-control-sm" name="twitter" value="{{$user->twitter}}">
							</div>
							<div class="form-group">
								<label class="control-label">Instagram</label>
								<input type="text" class="form-control form-control-sm" name="instagram" value="{{$user->instagram}}">
							</div>
							<div class="form-group">
								<label class="control-label">Linkedin</label>
								<input type="text" class="form-control form-control-sm" name="linkedin" value="{{$user->linkedin}}">
							</div>
							<div class="form-group">
								<label class="control-label">Password</label>
                                <br>
								<small>Keep these blank if you don't wish to change password.</small>
								<input type="password" class="form-control form-control-sm" name="password">
								<small id="pass_note" data-status=''></small>
							</div>
							<div class="form-group">
								<label class="label control-label">Confirm Password</label>
								<input type="password" class="form-control form-control-sm" name="password_confirmation">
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
			if(password_confirmation != '' && pass == ''){
				$('#pass_note').attr('data-status','2').html('');
				$('#pass_match').attr('data-status','1').html('');
			}
			else if(password_confirmation == '' && pass == ''){
				$('#pass_note').attr('data-status','1').html('');
				$('#pass_match').attr('data-status','1').html('');
			}else{
				if(password_confirmation == pass){
					$('#pass_match').attr('data-status','1').html('');
					$('#pass_note').attr('data-status','1').html('');
				}else{
					$('#pass_match').attr('data-status','2').html('');
					$('#pass_note').attr('data-status','1').html('');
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
			if($('[name="password"]').val() != '' || $('[name="password_confirmation"]').val() != ''){
				if($('#pass_match').attr('data-status') != 1 || $('#pass_note').attr('data-status') != 1){
					if($('#pass_match').attr('data-status') != 1){
                        if($('[name="password_confirmation"]').val() == '') {
                            console.log($('#pass_match').val());
                            $('#pass_match').html('<i class="text-danger">Required</i>');
                        }
                        else {
                            console.log($('#pass_match').val());
                            $('#pass_match').html('<i class="text-danger">Password does not match.</i>');
                        }
						$('[name="password"],[name="password_confirmation"]').addClass("border-danger")
					}
					if($('#pass_note').attr('data-status') != 1){
                        $('#pass_note').html('<i class="text-danger">Required</i>');
						$('[name="password"]').addClass("border-danger")
					}
					end_load();
					return false;
				}
			}
            var url = '{{route("admin.users.update", ":id")}}';
            url = url.replace(':id', '{{$user->slug}}');
			$.ajax({
				url:url,
				data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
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