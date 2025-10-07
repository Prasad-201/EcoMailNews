@extends('admin.layouts.body', ['title' => 'Pages', 'page'=> 'pages'])
@section('content')
	<div class="col-lg-12">
		<div class="container-fluid">
			<div class="card card-outline card-primary">
				<div class="card-header">
					List of Pages
				</div>
				<div class="card-body">
					<table class="table table-condensed">
						<colgroup>
							<col width="5%">
							<col width="20%">
							<col width="20%">
							<col width="40%">
						</colgroup>
						<thead>
							<tr>
								<th>#</th>
								<th>Category</th>
								<th>Parent Category</th>
								<th>Link</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							$i = 1;
							$cat = array();
							$cat[0]=array('name'=>'---');
							foreach($categories as $category) {
								$cat[$category->id] = $category;
							}
							foreach($cat as $k => $row):
								if($k == 0)
									continue;
							?>
							<tr>
								<td class="text-center"><b><?php echo $i++ ?></b></td>
								<td><?php echo $row['name'] ?></td>
								
								<td><p class="truncate-1"><a href="{{url('/')}}<?php echo $row['link'] ?>" target="_blank"><?php echo $row['link'] ?></a></p></td>
							</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<script>
	$(document).ready(function(){
		$('table').dataTable()
	})
	</script>
@endsection