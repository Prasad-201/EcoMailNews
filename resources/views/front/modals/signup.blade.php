<!-- Modal Sign Up-->
  <div class="modal fade" id="SignupModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
	  <div class="modal-content">
	  <button type="button" class="close text-right p-2" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
						<div class="p-4 ">
	      			<h3>Create an account with PMN Patralok</h3>

					  <div class="social-wrap">

							<p class="mb-3 text-center">Signup with the services</p>
							<p class="social-media d-flex justify-content-center">
								<a href="#" class="social-icon google d-flex align-items-center justify-content-center"><span class="fa-brands fa-google"></span></a>
									  <a href="#" class="social-icon facebook d-flex align-items-center justify-content-center"><span class="fa-brands fa-facebook"></span></a>
									  <a href="#" class="social-icon twitter d-flex align-items-center justify-content-center"><span class="fa-brands fa-instagram"></span></a>
                                      <a href="#" class="social-icon twitter d-flex align-items-center justify-content-center"><span class="fa-brands fa-twitter"></span></a>
									  <a href="#" class="social-icon twitter d-flex align-items-center justify-content-center"><span class="fa-brands fa-linkedin"></span></a>




								  </p>
								  <p class="or">
									<span>or</span>
								</p>
								<p class="mb-3 text-center">Fill up this form below</p>
					            </div>
							<form action="/register" method="POST" class="signup-form">
                                @csrf
                                @method('POST')
								<div class="row">
									<div class="col-md-12">
										<div class="form-group d-flex align-items-center">
					      			        <label class="label" for="firstname">First Name</label>
 		      			                    <input type="text" class="form-control" name="firstname" placeholder="First Name">
					      		        </div>
									</div>
									<div class="col-md-12">
										<div class="form-group d-flex align-items-center">
					      			        <label class="label" for="lastname">Last Name</label>
 		      			                    <input type="text" class="form-control" name="lastname" placeholder="Last Name">
					      		        </div>
									</div>
									<div class="col-md-12">
										<div class="form-group d-flex align-items-center">
					      			<label class="label" for="email">Email Address</label>
					      			<input type="text" class="form-control" name="email" placeholder="Your Email Address">
                                    
					      		</div>
									</div>
									<div class="col-md-12">
										<div class="form-group d-flex align-items-center">
					      			<label class="label" for="phone">Country</label>
					      			<select id="countries_phone1" class="form-control bfh-countries" data-country="IN" data-flags="true"></select>

					      		</div>
									</div>
                                    <div class="col-md-12">
										<div class="form-group d-flex align-items-center">
					      			<label class="label" for="phone">Phone no.</label>
					      			<input type="text" class="form-control bfh-phone" data-country="countries_phone1" placeholder="9999999999">
					      		</div>
									</div>
                        
									<div class="col-md-12">
										<div class="form-group d-flex align-items-center">
				            	<label class="label" for="password">Password</label>
				              <input type="password" class="form-control" name="password" placeholder="Password">
				            </div>
									</div>
                        
									<div class="col-md-12">
										<div class="form-group d-flex align-items-center">
				            	<label class="label" for="password_confirmation">Confirm Password</label>
				              <input type="password" class="form-control" name="password_confirmation" placeholder="Password">
				            </div>
									</div>
		
									<div class="col-md-12 my-4">
										<div class="form-group">
				            	<div class="w-100">
					            	<label class="checkbox-wrap checkbox-primary">I agree all statements in terms of service
												  <input type="checkbox" checked>
												  <span class="checkmark"></span>
												</label>
											</div>
				            </div>
									</div>
									<div class="col-md-12">
										<div class="form-group">
				            	<button type="submit" class="btn btn-secondary submit p-3">Create my account</button>
				            </div>
									</div>
								</div>

		          </form>
		          
		          <div class="w-100 text-center">
								<p class="mt-4">I'm already a member! <a data-toggle="modal" href="#SigninModal"">Sign In</a></p>
		          </div>
		        </div>

	  </div>
	</div>
  </div>


	<script src="js/jquery.min (2).js"></script>
  <script src="js/popper.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/main.js"></script>
	<!-- jQuery -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	
	<!-- Bootstrap -->
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	
	<!-- Bootstrap Form Helpers -->
	<script src="BootstrapFormHelpers-master/dist/js/bootstrap-formhelpers.min.js"></script>
    <script src="BootstrapFormHelpers-master/dist/js/bootstrap-formhelpers.js"></script>

	<script>
	function getVal() {
		// This will get the value of #timepicker
		alert($("#timepicker").val())
	}
	</script>