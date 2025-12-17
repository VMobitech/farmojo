@extends('layouts.admin-login')
@section('content')
<div class="row vh-100">
	<div class="col-sm-10 col-md-8 col-lg-6 col-xl-4 mx-auto d-table h-100">
		<div class="d-table-cell align-middle">
			<div class="card">
				<div class="card-body">
                    <div class="mb-3 text-center">
                       <img src="{{ url('/'.$setting->site_logo) }}" width="300" alt=""/>
                    </div>
					<div class="m-sm-4">
						<div class="row">
							@if (Session::has('success'))
							<div class="alert alert-danger text-center alert-dismissible" role="alert">
								<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
								<div class="alert-message">
									<strong>{{Session::get('success')}}</strong> 
								</div>
							</div>

							@endif
							@if (Session::has('error'))
							<div class="alert alert-danger text-center alert-dismissible" role="alert">
								<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
								<div class="alert-message">
									<strong>{{Session::get('error')}}</strong> 
								</div>
							</div>
							@endif
						</div>
						<img src="{{asset('admin/images/logo.jpg')}}" alt=""> 
						<form method="post" action="{{url('admin/authenticate')}}">
							@csrf
							<div class="mb-3">
								<label for="Email" class="form-label">Email</label>
								<div class="input-group">
									<span class="input-group-text" id="inputGroupPrepend1">@</span>
									<input type="text"  placeholder="Enter your email" name="email"   class="form-control @error('email') is-invalid  @enderror " id="email" aria-describedby="inputGroupPrepend1"
										>
									@error('email')
									<div class="invalid-feedback"> 
										{{$message}}
									</div>
									@enderror
								</div>
							</div>
							<div class="mb-3">
								<label for="Email" class="form-label">Password</label>
								<div class="input-group">
									<span class="input-group-text" id="inputGroupPrepend"><i class="align-middle" data-feather="lock"></i></span>
									<input type="password" placeholder="Enter your password" class="form-control  @error('password') is-invalid  @enderror "  name="password"  id="password" aria-describedby="inputGroupPrepend"
										>
										@error('password')
										<div class="invalid-feedback">
											{{$message}}
										</div>
										@enderror
								</div>
							</div>
							<div class="d-grid gap-2 mt-4">
								<input type="submit" class='btn btn-lg btn-primary' name="submit" value="Sign in">
								<!-- <a href="/admin"  class='btn btn-lg btn-primary'>Sign in</a> -->
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	const Toast = Swal.mixin({
  toast: true,
  position: "top-end", iconColor: 'white',
  showConfirmButton: false,
  customClass: {
    popup: 'colored-toast',
  },
  
  timer: 3000,
  timerProgressBar: true,
  didOpen: (toast) => {
    toast.onmouseenter = Swal.stopTimer;
    toast.onmouseleave = Swal.resumeTimer;
  }
});
@if (Session::has('error'))
	Toast.fire({
  icon: "error",
  title: "{{Session::get('error')}}"
});
@endif
@if (Session::has('success'))
	Toast.fire({
  icon: "success",
  title: "{{Session::get('success')}}"
});
@endif
</script>
@stop





