@extends('front.layout.app')

@section('title', 'About-Us')

@section('content')
	<!-- prs title wrapper Start -->
	<div class="prs_title_main_sec_wrapper">
		<div class="prs_title_img_overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_title_heading_wrapper">
						<h2>about us</h2>
						<ul>
							<li><a href="{{ route('home') }}">Home</a>
							</li>
							<li>&nbsp;&nbsp; >&nbsp;&nbsp; About us</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- prs title wrapper End -->
	<!-- prs about presenter wrapper Start -->
	<style>
		.prs_who_we_are_row{ display:flex; flex-wrap:wrap; align-items:center; }

		.prs_who_we_are_row .prs_about_pre_right_slider_sec_cont_wrapper ul{ display:inline-block; text-align:left; }
		.prs_who_we_are_row .prs_about_pre_right_slider_sec_wrapper{ max-width:100%; margin:0 auto; }
	</style>
	<div class="prs_about_presenter_main_wrapper">
		<div class="container">
			<div class="row prs_who_we_are_row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_heading_section_wrapper">
						<h2>About Presenter</h2>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
					<div class="prs_about_pre_right_sec_wrapper">
						<div class="prs_about_pre_right_slider_sec_cont_wrapper">
							<h2>Who we are</h2>
							<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiumod tempor nt ut
								labore et dolore magna aliqua. Ut enim ad minim veniams nostrud exerciton ullamco
								laboris nisi ut aliquip ex ea commodo consat.
								<br>
								<br>Duis aute irure dolor in it in voluptate it esscillumiore eu fugiat nulla pariatur.
								Excepteur sint occaeat idatat non proident, sunt in culpa qui officia deserunt mollit
								anim id estnm. ut perspiciatis unde omnis iste natus error sit voluptatem accusantium
								dolor- emque laudantium totam remquae.
							</p>
							<ul>
								<li><i class="fa fa-caret-right"></i> &nbsp;&nbsp; Movie Trailer Making</li>
								<li><i class="fa fa-caret-right"></i> &nbsp;&nbsp; Vfs Work shop</li>
							</ul>
							<ul class="prs_ap_ul_last">
								<li><i class="fa fa-caret-right"></i> &nbsp;&nbsp; Movie Trailer Making</li>
								<li><i class="fa fa-caret-right"></i> &nbsp;&nbsp; Vfs Work shop</li>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
					<div class="prs_about_pre_right_sec_wrapper">
						<div class="prs_about_pre_right_slider_sec_wrapper">
							<div class="owl-carousel owl-theme">
								<div class="item">
									<img src="{{ asset('front/images/content/about/ap2.jpg') }}" alt="about_img">
								</div>
								<div class="item">
									<img src="{{ asset('front/images/content/about/ap2.jpg') }}" alt="about_img">
								</div>
								<div class="item">
									<img src="{{ asset('front/images/content/about/ap2.jpg') }}" alt="about_img">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- prs about presenter wrapper End -->

	<!-- counter section start-->
	<div class="counter_section">
		<section class="counter-section section-padding">
			<div class="container">
				<div class="row">
					<div class="trucking_counter">
						<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 prs_count_colum1">
							<div class="con"> <i class="fa fa-user-o"></i>
							</div>
							<div class="count-description"> <span class="timer">2540</span>
								<h5 class="con1">Played Movies</h5>
							</div>
						</div>
						<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 prs_count_colum2">
							<div class="con"> <i class="fa fa-users"></i>
							</div>
							<div class="count-description"> <span class="timer">7325</span>
								<h5 class="con2">Locations</h5>
							</div>
						</div>
						<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 prs_count_colum3">
							<div class="con"> <i class="fa fa-snapchat"></i>
							</div>
							<div class="count-description"> <span class="timer">1924</span>
								<h5 class="con3">Screens</h5>
							</div>
						</div>
						<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 prs_count_colum4">
							<div class="con"> <i class="fa  fa-thumbs-o-up"></i>
							</div>
							<div class="count-description"> <span class="timer">4275</span>
								<h5 class="con4">Seats</h5>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
	<!-- counter section end-->
	<!-- prs Newsletter Wrapper Start
	<div class="prs_newsletter_wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
					<div class="prs_newsletter_text">
						<h3>Get update sign up now !</h3>
					</div>
				</div>
				<div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
					<div class="prs_newsletter_field">
						<input type="text" placeholder="Enter Your Email">
						<button type="submit">Submit</button>
					</div>
				</div>
			</div>
		</div>
	</div>
         prs Newsletter Wrapper End -->

	<style>
		.prs_footer_brand_wrapper{float:left;width:100%;}
		.prs_footer_brand_wrapper img{max-width:170px;margin-bottom:18px;}
		.prs_footer_brand_wrapper p{font-size:14px;line-height:24px;color:rgba(255,255,255,0.57);margin-bottom:22px;}
		.prs_footer_contact_list{list-style:none;margin:0;padding:0;float:left;width:100%;}
		.prs_footer_contact_list li{display:flex;align-items:flex-start;gap:12px;margin-top:14px !important;float:none !important;width:100% !important;color:rgba(255,255,255,0.57);font-size:14px;line-height:22px;}
		.prs_footer_contact_list li i{color:#f7931d;font-size:15px;margin-top:3px;flex-shrink:0;width:16px;text-align:center;}
		.prs_footer_contact_list li a{color:rgba(255,255,255,0.57);transition:color 0.3s;}
		.prs_footer_contact_list li a:hover{color:#f7931d;}
		.prs_footer_social_inline{margin-top:22px;}
		.prs_footer_social_inline a{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:50%;border:1px solid rgba(255,255,255,0.2);color:rgba(255,255,255,0.7);margin-right:8px;transition:all 0.3s;}
		.prs_footer_social_inline a:hover{background:#f7931d;border-color:#f7931d;color:#fff;}
		.prs_footer_social_inline svg{width:14px;height:14px;fill:currentColor;}
	</style>
@endsection

@push('scripts')
	<script src="{{ asset('front/js/jquery.countTo.js') }}"></script>
	<script src="{{ asset('front/js/jquery.inview.min.js') }}"></script>
@endpush
