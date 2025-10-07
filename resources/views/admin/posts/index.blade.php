@extends('admin.layouts.body', ['title' => 'Content List', 'page'=> 'content_list'])
@section('content')
	<div class="col-lg-12">
		<div class="card card-outline card-success">
			<div class="card-header">
				<div class="card-tools">
					<a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="{{route('admin.posts.create')}}"><i class="fa fa-plus"></i> Add New Content</a>
				</div>
			</div>
			<div class="card-body">
				<table class="table tabe-hover table-bordered" id="list">
					<thead>
						<tr>
							<th class="text-center">#</th>
							<th>Date Posted</th>
							<th>Title</th>
							<th>Author Details</th>
							<th>Date Modified</th>
                            <th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						@foreach($posts as $post)
						<tr>
							<th class="text-center">{{$loop->iteration}}</th>
							<td><b>{{ date("M d, Y",strtotime($post->created_at)) }}</b></td>
							<td><b><a href="{{route('admin.posts.show', $post->slug)}}">{{ ucwords($post->title) }}</a></b></td>
							<td>
								<p><b>Name: {{ $post->author->name ?? '---'}}</b></p>
								<p><b>Email: {{ $post->author->email ?? '---' }}</b></p>
							</td>
							<td><b>{{ !empty($post->updated_at) ? date("M d, Y",strtotime($post->updated_at)) : ' ---' }}</b></td>
							<td class="text-center">
								<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle post-status" id="post-status-{{$post->id}}" data-toggle="dropdown" aria-expanded="true">
                                    {{ ucwords($post) }}
                                </button>
                                <div class="dropdown-menu" style="">
                                    @foreach ($postStatuses as $postStatus)
                                        <a class="dropdown-item update-post-status" href="javascript:void(0)" data-post-id="{{ $post->id }}" data-status-id="{{ $postStatus->id }}" data-status-name="{{ $postStatus->name }}">{{ $postStatus->name }}</a>
                                        <div class="dropdown-divider"></div>
                                    @endforeach
                                </div>
							</td>
							<td class="text-center">
								<button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
                                    Action
                                </button>
                                <div class="dropdown-menu" style="">
                                    <a class="dropdown-item view_content" href="javascript:void(0)" data-id="{{ $post->id }}">View</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{route('admin.posts.edit', $post->slug)}}">Edit</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item delete_content" href="javascript:void(0)" data-id="{{ $post->id }}">Delete</a>
                                </div>
							</td>
						</tr>	
						@endforeach
					</tbody>
				</table>
			</div>
		</div>
	</div>
	<script>
		$(document).ready(function(){
			$('#list').dataTable()
            // $('.view_content').click(function(){
            // 	uni_modal("<i class='fa fa-id-card'></i> User Details","view_content.php?id="+$(this).attr('data-id'))
            // })
            $('.delete_content').click(function(){
                _conf("Are you sure to delete this content?","delete_content",[$(this).attr('data-id')])
            })

            $('.update-post-status').click(function(){
                updatePostStatus($(this).data('post-id'), $(this).data('status-id'), $(this).data('status-name'));
            });
		})
		function delete_content($id){
			start_load()
			var url = '{{route("admin.posts.destroy", ":id")}}';
			url = url.replace(':id', $id);
			$.ajax({
				url:url,
				type:'DELETE',
				data:{_token:'{{csrf_token()}}', id:$id},
				success:function(resp){
					if(resp==1){
						alert_toast("Data successfully deleted",'success')
						setTimeout(function(){
							location.reload()
						},1500)

					}
				}
			})
		}
		function updatePostStatus($postId, $statusId, $statusName){
			var url = '{{route("admin.posts.updateStatus")}}';
			$.ajax({
				url:url,
				type:'POST',
				data:{_token:'{{csrf_token()}}', post_id:$postId, status_id:$statusId},
				success:function(resp){
                    $('#post-status-'+$postId).text($statusName);
				},
                error: function(err){
                    toastr.warning(err.responseJSON.message);
                }
			})
		}
	</script>
@endsection