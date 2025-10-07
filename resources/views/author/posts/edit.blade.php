@extends('author.layouts.body', ['title' => 'Edit Content', 'page'=> 'content_list'])
@section('content')
	<div class="col-lg-12">
		<div class="card">
			<div class="card-body">
				<form action="" id="manage_content">
					@csrf
                    @method('PUT')
					<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
					<div class="row">
						<div class="col-md-6 form-group">
							<label for="title">Title</label>
							<input type="text" class="form-control form-control-sm" name="title" value="{{ $post->title ?? '' }}" required>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 form-group">
							<label for="subtitle">Subtitle</label>
							<input type="text" class="form-control form-control-sm" name="subtitle" value="{{ $post->subtitle ?? '' }}" required>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 form-group">
							<label for="featured_type">Featured Level</label>
							<select class="form-control form-control-sm select2" name="featured_type" id="featured_type" required>
								<option value=""></option>
								@foreach($featuredTypes as $featuredType)

								<option value="{{$featuredType->id}}" {{$post->featuredType->id == $featuredType->id ? 'selected':''}}>{{$featuredType->name}}</option>

								@endforeach
							</select>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 form-group">
							<label for="category_id">Category</label>
							<select class="form-control form-control-sm select2" name="category_id" id="category_id" required>
								<option value=""></option>
								@foreach($categories as $category)

								<option value="<?php echo $category->id ?>" <?php echo isset($post->category_id) && $post->category_id == $category->id ? 'selected' : '' ?>><?php echo $category->name ?></option>

								@endforeach
							</select>
						</div>
					</div>
					{{-- <div class="row">
						<div class="col-md-10 form-group">
							<label for="content">Content</label>
							<textarea name="content" id="content" cols="30" rows="10" class="form-control">
								{{ $post->body ?? '' }}
							</textarea>
						</div>
					</div> --}}
					<div class="row">
						<div class="col-md-10 form-group">
							<label for="body">Content</label>
                            <div class="border">
                                <div id="post_body"></div>
                            </div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="no_cover_image" id="no-cover-image" value="">
                                <label for="no-cover-image" class="form-check-label">This post doesn't have a cover photo</label>
                            </div>
						</div>
					</div>
                    <div class="cover-image-group">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="" class="control-label">Banner/Cover Image</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="customFile" name="img" onchange="displayImg(this,$(this))">
                                    <label class="custom-file-label" for="customFile">Choose file</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <div class="form-group d-flex justify-content-center align-items-center">
                                    <img src="{{$post->banner_img ? url('/') .'/storage/'.$post->banner_img: url('/') . '/storage/images/post-banner.jpg'}}" alt="Image" id="cimg" class="img-fluid img-thumbnail ">
                                </div>
                                <div class="form-group">
                                    <label for="owner">Image Owner</label>
                                    <input type="text" class="form-control form-control-sm" name="owner" value="" placeholder="Owner name..">
                                    <input type="text" class="form-control form-control-sm" name="owner_url" value="" placeholder="url..">
                                </div>
                                <div class="form-group">
                                    <label for="source">Image Source</label>
                                    <input type="text" class="form-control form-control-sm" name="source" value="" placeholder="Source name..">
                                    <input type="text" class="form-control form-control-sm" name="source_url" value="" placeholder="url..">
                                </div>
                                <div class="form-group">
                                    <label for="license">Image License</label>
                                    <input type="text" class="form-control form-control-sm" name="license" value="" placeholder="License..">
                                    <input type="text" class="form-control form-control-sm" name="license_url" value="" placeholder="url..">
                                </div>
                                <div class="form-group">
                                    <label for="citation">Image Citation</label>
                                    <input type="text" class="form-control form-control-sm" name="citation" value="" placeholder="Citation..">
                                </div>
                            </div>
                        </div>
                    </div>
					<div class="row">
						<div class="col-md-6 form-group">
							<label for="meta_tags">Tags</label>
							<div id="tfield" class="mb-1 ">
							<?php
							if($post->meta_keywords){
								foreach(explode(',', $post->meta_keywords) as $k => $v){
									echo '<span class="badge badge-info bg-gradient-info px-2 py2 tag-item mx-2 ">'.$v.' <input type="hidden" name="tags[]" value="'.$v.'"> <span class="rem-tag ml-2"><i class="fa fa-times"></i></span></span>';
								}
							}
							?>
							</div>
							<input type="text" id="tags" class="form-control form-control-sm">
							<small><i>Insert (,) "COMMA" to Insert Tag.</i></small>
						</div>
					</div>

					<hr>
					<div class="col-lg-12 text-right justify-content-center d-flex">
						<button class="btn btn-primary mr-2">Save</button>
						<button class="btn btn-secondary" type="button" onclick="location.href = 'index.php?page=content_list'">Cancel</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<style>
		img#cimg{
			max-width: 75%;
			max-height: 30vh;
		}
		.rem-tag{
			cursor: pointer;
		}
	</style>
	<script>
		function create_tags($tag){
			if($tag == '' || $tag == null)
				return false;
			$tag = $tag.replace(/,/g,'')
			var span = $('<span class="badge badge-info bg-gradient-info px-2 py2 tag-item mx-2 ">'+$tag+' <input type="hidden" name="tags[]" value="'+$tag+'"> <span class="rem-tag ml-2"><i class="fa fa-times"></i></span></span>')
			$('#tfield').append(span)
			rem_tag()
		}
		function rem_tag(){
			$('.rem-tag').click(function(){
				$(this).closest('.tag-item').remove()
			})
		}
		$('#tags').on('keyup keypress',function(e){
			// e.preventDefault()
			var keyCode = e.keyCode || e.which;
			if(keyCode == 188 || keyCode == 13){
				create_tags($(this).val())
				$(this).val('')
				return false;
			}
		})
		$(document).ready(function(){
			$('#content').summernote({
					height: "50vh",
					disableDragAndDrop:true,
					toolbar: [
							[ 'style', [ 'style' ] ],
							[ 'font', [ 'bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear'] ],
							[ 'fontname', [ 'fontname' ] ],
							[ 'fontsize', [ 'fontsize' ] ],
							[ 'color', [ 'color' ] ],
							[ 'para', [ 'ol', 'ul', 'paragraph', 'height' ] ],
							[ 'table', [ 'table' ] ],
							[ 'insert', [ 'link','picture' ] ],
							[ 'view', [ 'undo', 'redo', 'fullscreen', 'codeview', 'help' ] ],
							['mybutton', ['myVideo']]
					],
					callbacks:{
						onImageUpload: function(files) {
						saveImg(files[0]);
					}
					},
					buttons: {
						myVideo: function(context) {
							var ui = $.summernote.ui;
							var button = ui.button({
								contents: '<i class="fa fa-video"/>',
								tooltip: 'video',
								click: function() {
									var div = document.createElement('div');
									div.classList.add('embed-container');
									var _url = prompt('Enter video url:')
									if(_url == null || _url == '' ){
										return false;
									}
									div.innerHTML = _url;
									console.log(div)
									context.invoke('editor.insertNode', div);
								}
							});

							return button.render();
						}
				}

			})
			function saveImg(_file){
					var data = new FormData();
					data.append("image", _file);
					data.append("_token", '{{ csrf_token() }}');
				$.ajax({
						data: data,
						type: "POST",
						url: "{{route('author.images.store')}}",
						cache: false,
						contentType: false,
						processData: false,
						success: function(resp) {
							var image = $('<img>').attr('src', resp);
							$('#content').summernote("insertNode", image[0]);
						}
					});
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
        $(document).ready(function () {
            const oldPostBody = JSON.parse({!! json_encode($post->body) !!});
            const editor = new EditorJS({
                holder: 'post_body',
                @include('sections.editorjs-config')
                data: oldPostBody
            });

            $('#manage_content').submit(function(e){
                e.preventDefault()
                $('input').removeClass("border-danger")
                start_load()
                $('#msg').html('')
                if($('[name="tags[]"]').length <=0){
                            alert_toast("Enter tag for atleast 1.","error")
                            $('#tags').addClass("border-danger")
                            end_load()
                            return false;
                }
                var url = '{{route("author.posts.update", ":id")}}';
                url = url.replace(':id', '{{$post->slug}}');
                var formData = new FormData($(this)[0]);
                editor.save().then((outputData) => {
                    let postBody = JSON.stringify(outputData);
                    formData.append('content_type', 'editorjs');
                    formData.append('body', postBody);
                    $.ajax({
                        url:url,
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        method: 'POST',
                        success:function(resp){
                            if(resp == 1){
                                alert_toast('Data successfully saved.',"success");
                                setTimeout(function(){
                                    location.replace('{{route("author.posts.index")}}')
                                },750)
                            }else if(resp == 2){
                                $('#msg').html("<div class='alert alert-danger'>Email already exist.</div>");
                                $('[name="email"]').addClass("border-danger")
                                end_load()
                            }
                        }
                    })
                }).catch((error) => {
                    console.log('Saving failed: ', error)
                });
            });
        });

	</script>
    @include('sections.featured-type-js')
@endsection