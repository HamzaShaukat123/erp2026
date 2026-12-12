<!-- @include('../layouts.header')
	<body>
		<section class="body">
			@include('../layouts.pageheader')			
            <div class="inner-wrapper cust-pad">
				<section role="main" class="content-body" style="margin:0px">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="main-error mb-3">
                                <h2 class="error-code text-dark text-center font-weight-semibold m-0"> <i class="fa fa-ban"></i> Access Denied </h2>
                                <p class="error-explanation text-center">We're sorry, you are not allowed to access this page.</p>
                                <a href="javascript:history.back()" class="text-center" style="display:block"><i class="fa fa-arrow-left"></i> Go Back<a>
                            </div>
                        </div>
                    </div>
                </section>		
			</div>
		</section>
        @include('../layouts.footerlinks')
	</body>
</html> -->


@include('layouts.header')
	<body>
		<section class="body">
			@include('layouts.pageheader')
			<div class="inner-wrapper cust-pad">
				<section role="main" class="content-body" style="margin:0px">
					<div class="row">
						<div class="col-lg-12">
							<div class="main-error mb-3">
								<h2 class="error-code text-dark text-center font-weight-semibold m-0">
									<i class="fa fa-ban" aria-hidden="true"></i> Access Denied
								</h2>
								<p class="error-explanation text-center">We're sorry, you are not allowed to access this page.</p>
								<a href="{{ url('/') }}"
								   onclick="if (history.length > 1) { history.back(); return false; }"
								   class="text-center d-block">
									<i class="fa fa-arrow-left" aria-hidden="true"></i> Go Back
								</a>
							</div>
						</div>
					</div>
				</section>
			</div>
		</section>

		<script>
			window.addEventListener('load', function () {
				document.querySelectorAll('body *').forEach(function (el) {
					var pos = getComputedStyle(el).position;
					if ((pos === 'fixed' || pos === 'absolute') &&
						el.offsetWidth >= window.innerWidth * 0.9 &&
						el.offsetHeight >= window.innerHeight * 0.9) {
						el.style.display = 'none';
					}
				});
			});
		</script>
	</body>
</html>