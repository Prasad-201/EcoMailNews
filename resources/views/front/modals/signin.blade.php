<!-- Modal Sign Up-->
  <div class="modal fade" id="SigninModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
	  <div class="modal-content">
	  <button type="button" class="close text-right p-2" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
						<div class="p-4 ">
	      			<h3>Login with your Account</h3>

					  <div class="social-wrap">

							<p class="mb-3 text-center">SSO Login</p>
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
								<p class="mb-3 text-center">Login with your Email & Password</p>
					            </div>
							<form action="/login" method="POST" class="signup-form">
                                @csrf
                                @method('POST')
								<div class="row">
									<div class="col-md-12">
										<div class="form-group d-flex align-items-center">
										<label class="label" for="email">Email Address</label>
					      			    <input type="text" class="form-control" name="email" placeholder="Your Email Address">
					      		</div>
									</div>
									<div class="col-md-12">
										<div class="form-group d-flex align-items-center">
				            	        <label class="label" for="password">Password</label>
				                        <input type="password" class="form-control" name="password" placeholder="Password">
				                        </div>
									</div>
		
								
									</div>
									<div class="col-md-12">
										<div class="form-group">
				            	<button type="submit" class="btn btn-secondary submit p-3">Login</button>
				            </div>
									</div>
								</div>

		          </form>
		          
		          <div class="w-100 text-center">
								<p class="mt-4">Not Registered yet? <a data-toggle="modal" href="#SignupModal">Sign Up</a> here</p>
		          </div>
		        </div>

	  </div>
	</div>
  </div>


