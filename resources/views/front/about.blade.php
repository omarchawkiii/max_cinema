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
							<li><a href="#">Home</a>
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
	<!-- prs videos&photos slider Start -->
	<div class="prs_vp_main_section_wrapper prs_about_vp_main_section_wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_heading_section_wrapper">
						<h2>Video & photos</h2>
					</div>
				</div>
				<div class="prs_vp_main_slider_wrapper">
					<div class="prs_vp_left_slidebar_wrapper">
						<div class="wrap-album-slider">
							<ul class="prs_vp_left_slider">
								<li class="album-slider__item prs_vp_hover_overlay">
									<figure class="album">
										<div class="prs_vp_img_overlay">
											<img src="{{ asset('front/images/content/vp1.jpg') }}" alt="vp_img"> <a
												href="{{ asset('front/images/content/vp1.jpg') }}" class="venobox info"
												data-title="PORTFOLIO TITTLE" data-gall="gall12"><i
													class="fa fa-search"></i></a>
										</div>
									</figure>
									<!-- End album -->
								</li>
								<li class="album-slider__item prs_vp_hover_overlay">
									<figure class="album">
										<div class="prs_vp_img_overlay">
											<img src="{{ asset('front/images/content/vp2.jpg') }}" alt="vp_img"> <a
												href="{{ asset('front/images/content/vp2.jpg') }}" class="venobox info"
												data-title="PORTFOLIO TITTLE" data-gall="gall12"><i
													class="fa fa-search"></i></a>
										</div>
									</figure>
									<!-- End album -->
								</li>
								<li class="album-slider__item prs_vp_hover_overlay">
									<figure class="album">
										<div class="prs_vp_img_overlay">
											<img src="{{ asset('front/images/content/vp3.jpg') }}" alt="vp_img"> <a
												href="{{ asset('front/images/content/vp3.jpg') }}" class="venobox info"
												data-title="PORTFOLIO TITTLE" data-gall="gall12"><i
													class="fa fa-search"></i></a>
										</div>
									</figure>
									<!-- End album -->
								</li>
								<li class="album-slider__item prs_vp_hover_overlay">
									<figure class="album">
										<div class="prs_vp_img_overlay">
											<img src="{{ asset('front/images/content/vp4.jpg') }}" alt="vp_img"> <a
												href="{{ asset('front/images/content/vp4.jpg') }}" class="venobox info"
												data-title="PORTFOLIO TITTLE" data-gall="gall12"><i
													class="fa fa-search"></i></a>
										</div>
									</figure>
									<!-- End album -->
								</li>
								<li class="album-slider__item prs_vp_hover_overlay">
									<figure class="album">
										<div class="prs_vp_img_overlay">
											<img src="{{ asset('front/images/content/vp5.jpg') }}" alt="vp_img"> <a
												href="{{ asset('front/images/content/vp5.jpg') }}" class="venobox info"
												data-title="PORTFOLIO TITTLE" data-gall="gall12"><i
													class="fa fa-search"></i></a>
										</div>
									</figure>
									<!-- End album -->
								</li>
								<li class="album-slider__item prs_vp_hover_overlay">
									<figure class="album">
										<div class="prs_vp_img_overlay">
											<img src="{{ asset('front/images/content/vp6.jpg') }}" alt="vp_img"> <a
												href="{{ asset('front/images/content/vp6.jpg') }}" class="venobox info"
												data-title="PORTFOLIO TITTLE" data-gall="gall12"><i
													class="fa fa-search"></i></a>
										</div>
									</figure>
									<!-- End album -->
								</li>
							</ul>
						</div>
					</div>
					<div class="prs_vp_center_slidebar_wrapper">
						<div class="prs_vp_center_slider">
							<div class="owl-carousel owl-theme">
								<div class="item">
									<div class="prs_vp_center_slider_img_wrapper">
										<img src="{{ asset('front/images/content/vp7.jpg') }}" alt="vp_img">
									</div>
								</div>
								<div class="item">
									<div class="prs_vp_center_slider_img_wrapper">
										<img src="{{ asset('front/images/content/vp7.jpg') }}" alt="vp_img">
									</div>
								</div>
								<div class="item">
									<div class="prs_vp_center_slider_img_wrapper">
										<img src="{{ asset('front/images/content/vp7.jpg') }}" alt="vp_img">
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="prs_vp_right_slidebar_wrapper">
						<div class="wrap-album-slider">
							<ul class="prs_vp_right_slider">
								<li class="album-slider__item prs_vp_hover_overlay">
									<figure class="album">
										<div class="prs_vp_img_overlay">
											<img src="{{ asset('front/images/content/vp6.jpg') }}" alt="vp_img"> <a
												href="{{ asset('front/images/content/vp6.jpg') }}" class="venobox info"
												data-title="PORTFOLIO TITTLE" data-gall="gall12"><i
													class="fa fa-search"></i></a>
										</div>
									</figure>
									<!-- End album -->
								</li>
								<li class="album-slider__item prs_vp_hover_overlay">
									<figure class="album">
										<div class="prs_vp_img_overlay">
											<img src="{{ asset('front/images/content/vp5.jpg') }}" alt="vp_img"> <a
												href="{{ asset('front/images/content/vp5.jpg') }}" class="venobox info"
												data-title="PORTFOLIO TITTLE" data-gall="gall12"><i
													class="fa fa-search"></i></a>
										</div>
									</figure>
									<!-- End album -->
								</li>
								<li class="album-slider__item prs_vp_hover_overlay">
									<figure class="album">
										<div class="prs_vp_img_overlay">
											<img src="{{ asset('front/images/content/vp4.jpg') }}" alt="vp_img"> <a
												href="{{ asset('front/images/content/vp4.jpg') }}" class="venobox info"
												data-title="PORTFOLIO TITTLE" data-gall="gall12"><i
													class="fa fa-search"></i></a>
										</div>
									</figure>
									<!-- End album -->
								</li>
								<li class="album-slider__item prs_vp_hover_overlay">
									<figure class="album">
										<div class="prs_vp_img_overlay">
											<img src="{{ asset('front/images/content/vp3.jpg') }}" alt="vp_img"> <a
												href="{{ asset('front/images/content/vp3.jpg') }}" class="venobox info"
												data-title="PORTFOLIO TITTLE" data-gall="gall12"><i
													class="fa fa-search"></i></a>
										</div>
									</figure>
									<!-- End album -->
								</li>
								<li class="album-slider__item prs_vp_hover_overlay">
									<figure class="album">
										<div class="prs_vp_img_overlay">
											<img src="{{ asset('front/images/content/vp2.jpg') }}" alt="vp_img"> <a
												href="{{ asset('front/images/content/vp2.jpg') }}" class="venobox info"
												data-title="PORTFOLIO TITTLE" data-gall="gall12"><i
													class="fa fa-search"></i></a>
										</div>
									</figure>
									<!-- End album -->
								</li>
								<li class="album-slider__item prs_vp_hover_overlay">
									<figure class="album">
										<div class="prs_vp_img_overlay">
											<img src="{{ asset('front/images/content/vp1.jpg') }}" alt="vp_img"> <a
												href="{{ asset('front/images/content/vp1.jpg') }}" class="venobox info"
												data-title="PORTFOLIO TITTLE" data-gall="gall12"><i
													class="fa fa-search"></i></a>
										</div>
									</figure>
									<!-- End album -->
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- prs videos&photos slider End -->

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
								<h5 class="con1">Sucess Movie</h5>
							</div>
						</div>
						<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 prs_count_colum2">
							<div class="con"> <i class="fa fa-users"></i>
							</div>
							<div class="count-description"> <span class="timer">7325</span>
								<h5 class="con2">Happy Clents</h5>
							</div>
						</div>
						<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 prs_count_colum3">
							<div class="con"> <i class="fa fa-snapchat"></i>
							</div>
							<div class="count-description"> <span class="timer">1924</span>
								<h5 class="con3">Awards</h5>
							</div>
						</div>
						<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 prs_count_colum4">
							<div class="con"> <i class="fa  fa-thumbs-o-up"></i>
							</div>
							<div class="count-description"> <span class="timer">4275</span>
								<h5 class="con4">Sucess Movie</h5>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
	<!-- counter section end-->
	<!-- prs patner slider Start -->
	<div class="prs_patner_main_section_wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_heading_section_wrapper">
						<h2>Our Patner’s</h2>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_pn_slider_wraper">
						<div class="owl-carousel owl-theme">
							<div class="item">
								<div class="prs_pn_img_wrapper">
									<img src="{{ asset('front/images/content/p1.jpg') }}" alt="patner_img">
								</div>
							</div>
							<div class="item">
								<div class="prs_pn_img_wrapper">
									<img src="{{ asset('front/images/content/p2.jpg') }}" alt="patner_img">
								</div>
							</div>
							<div class="item">
								<div class="prs_pn_img_wrapper">
									<img src="{{ asset('front/images/content/p3.jpg') }}" alt="patner_img">
								</div>
							</div>
							<div class="item">
								<div class="prs_pn_img_wrapper">
									<img src="{{ asset('front/images/content/p4.jpg') }}" alt="patner_img">
								</div>
							</div>
							<div class="item">
								<div class="prs_pn_img_wrapper">
									<img src="{{ asset('front/images/content/p5.jpg') }}" alt="patner_img">
								</div>
							</div>
							<div class="item">
								<div class="prs_pn_img_wrapper">
									<img src="{{ asset('front/images/content/p6.jpg') }}" alt="patner_img">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- prs patner slider End -->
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
@endsection
