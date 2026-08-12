@extends('front.layout.app')

@section('title', 'Showtime')

@section('content')
	<!-- prs title wrapper Start -->
	<style>
		.prs_title_main_sec_wrapper{ background:linear-gradient(120deg, red, #f7931d, #932990) !important; }
		.st_calender_tabs{ background:#fff; border-radius:16px; padding:10px; box-shadow:0 10px 30px rgba(0,0,0,0.08); margin-bottom:10px; width:100%; }
		.st_calender_tabs .nav-tabs{ border-bottom:none; display:flex; flex-wrap:wrap; gap:10px; width:100%; margin:0 !important; }
		.st_calender_tabs .nav-tabs>li{ flex:1 1 0; min-width:78px; text-align:center; margin-right:0 !important; float:none !important; }
		.st_calender_tabs .nav-tabs>li>a{ width:100% !important; height:86px !important; display:flex !important; flex-direction:column; align-items:center; justify-content:center; gap:6px; border:none !important; border-radius:12px !important; background:#f5f5f7 !important; margin:0 !important; padding:0 !important; font-weight:700; transition:all 0.3s; }
		.st_calender_tabs .nav-tabs>li>a span{ display:block !important; float:none !important; width:auto !important; height:auto !important; background:transparent !important; margin:0 !important; color:#8a8a8a !important; font-size:13px !important; font-weight:600; text-transform:uppercase; letter-spacing:0.5px; }
		.st_calender_tabs .nav-tabs>li>a b{ font-size:24px; font-weight:800; color:#333; }
		.st_calender_tabs .nav-tabs>li>a:hover{ background:#ececf1 !important; }
		.st_calender_tabs .nav-tabs>li.active>a, .st_calender_tabs .nav-tabs>li.active>a:hover, .st_calender_tabs .nav-tabs>li.active>a:focus{ width:100%; height:86px; background:linear-gradient(120deg, red, #f7931d, #932990) !important; }
		.st_calender_tabs .nav-tabs>li.active>a span{ color:rgba(255,255,255,0.85) !important; }
		.st_calender_tabs .nav-tabs>li.active>a b{ color:#fff !important; }
		.st_calender_row_cont{ background:#fff; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,0.06); margin-bottom:18px !important; padding:20px; transition:transform 0.3s, box-shadow 0.3s; display:flex; align-items:center; flex-wrap:wrap; }
		.st_calender_row_cont .st_calender_asc, .st_calender_row_cont .st_calen_asc_tecket_time_select{ float:none; }
		.st_calender_row_cont:hover{ transform:translateY(-3px); box-shadow:0 12px 26px rgba(0,0,0,0.1); }
		.st_calen_movie_poster{ float:left; height:180px; object-fit:cover; border-radius:8px; margin-right:14px; box-shadow:0 4px 10px rgba(0,0,0,0.15); }
		.st_calen_movie_info{  max-width:220px; padding-top:6px; }
		.st_calen_movie_info h4{ font-size:16px; font-weight:700; color:#222; margin:0; letter-spacing:0; }
		.st_calen_movie_info small{     margin-bottom: 5px; display:block; font-size:12px; color:#999; letter-spacing:0.3px; }
		.st_calen_asc_tecket_time_select ul li a{ border-radius:8px !important; font-weight:700; }
		.st_calen_asc_tecket_time_select ul li a:hover{ background:linear-gradient(120deg, red, #f7931d, #932990) !important; color:#fff !important; border-color:transparent !important; }
		.prs_mcc_left_side_wrapper{ background:#fff; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,0.06); padding:20px; }
		.prs_mcc_left_searchbar_wrapper input{ border-radius:8px !important; }
		.prs_mcc_left_searchbar_wrapper button{ border-radius:8px !important; background:linear-gradient(120deg, red, #f7931d, #932990) !important; }
		@media (max-width: 767px){
			.st_calender_row_cont{ flex-direction:column; text-align:center; }
			.st_calen_movie_poster{ float:none; display:block; margin:0 auto 18px; }
			.st_calen_movie_info{ margin:0 auto 6px; text-align:center; max-width:100%; }
			.st_calen_asc_tecket_time_select{ margin-left:0 !important; width:100%; text-align:center; }
			.st_calen_asc_tecket_time_select ul{ display:flex; flex-wrap:wrap; justify-content:center; }
		}
	</style>
	<div class="prs_title_main_sec_wrapper">
		<div class="prs_title_img_overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_title_heading_wrapper">
						<h2>Showtime</h2>
						<ul>
							<li><a href="{{ route('home') }}">Home</a>
							</li>
							<li>&nbsp;&nbsp; >&nbsp;&nbsp; Showtime</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- prs title wrapper End -->
	<!-- prs video top Start -->
	<div class="prs_booking_main_div_section_wrapper">

		<!-- st slider rating wrapper Start -->
		<div class="st_slider_rating_main_wrapper float_left">
			<div class="container">
				<div class="st_calender_tabs">
					<ul class="nav nav-tabs">
						<li class="active"> <a data-toggle="tab" href="#home"><span>WED</span> <b>19</b></a>
						</li>
						<li class="nav-item">
							<a data-toggle="tab" href="#menu1"><span>THU</span> <b>20</b></a>
						</li>
						<li>
							<a data-toggle="tab" href="#menu2"><span>FRI</span> <b>21</b></a>
						</li>
						<li>
							<a data-toggle="tab" href="#menu3"><span>SAT</span> <b>22</b></a>
						</li>
						<li>
							<a data-toggle="tab" href="#menu4"><span>SUN</span> <b>23</b></a>
						</li>
						<li>
							<a data-toggle="tab" href="#menu5"><span>MON</span> <b>24</b></a>
						</li>
						<li>
							<a data-toggle="tab" href="#menu6"><span>TUE</span> <b>25</b></a>
						</li>
					</ul>
				</div>
			</div>
		</div>
		<!-- st slider rating wrapper End -->
		<!-- st slider sidebar wrapper Start -->
		<div class="st_slider_index_sidebar_main_wrapper st_slider_index_sidebar_main_wrapper_booking float_left">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
						<div class="st_indx_slider_main_container float_left">
							<div class="row">
								<div class="col-md-12">
									<div class="tab-content">
										<div id="home" class="tab-pane active">
											<div class="st_calender_contant_main_wrapper float_left">
												<div class="st_calender_row_cont float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up1.jpg') }}" alt="movie_img">
													</div>
													<div class="st_calen_asc_tecket_time_select">
                                                        <div class="st_calen_movie_info">
															<h4>Aquaman</h4>
															<small>English, Hindi, Tamil</small>
														</div>
														<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">10:00 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up2.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Busting Car</h4>
															<small>English, Hindi</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up3.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>The Last Horizon</h4>
															<small>English, Tamil, Telugu</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up4.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Shadow Realm</h4>
															<small>English, Hindi, Malayalam</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
														</ul>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up5.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Crimson Sky</h4>
															<small>English, Punjabi</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up6.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Silent Echo</h4>
															<small>English, Hindi, Kannada</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up7.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Midnight Chase</h4>
															<small>English, Tamil</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up8.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Golden Hour</h4>
															<small>English, Hindi, Bengali</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div
													class="st_calender_row_cont st_calender_row_cont2 st_calender_row_cont_last float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up1.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Aquaman</h4>
															<small>English, Hindi, Tamil</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
											</div>
										</div>
										<div id="menu1" class="tab-pane fade">
											<div class="st_calender_contant_main_wrapper float_left">
												<div class="st_calender_row_cont float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up2.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Busting Car</h4>
															<small>English, Hindi</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">10:00 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up3.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>The Last Horizon</h4>
															<small>English, Tamil, Telugu</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up4.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Shadow Realm</h4>
															<small>English, Hindi, Malayalam</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up5.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Crimson Sky</h4>
															<small>English, Punjabi</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
														</ul>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up6.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Silent Echo</h4>
															<small>English, Hindi, Kannada</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="#">06:30 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div
													class="st_calender_row_cont st_calender_row_cont2 st_calender_row_cont_last float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up7.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Midnight Chase</h4>
															<small>English, Tamil</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
											</div>
										</div>
										<div id="menu2" class="tab-pane fade">
											<div class="st_calender_contant_main_wrapper float_left">
												<div class="st_calender_row_cont float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up8.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Golden Hour</h4>
															<small>English, Hindi, Bengali</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">10:00 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up1.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Aquaman</h4>
															<small>English, Hindi, Tamil</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up2.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Busting Car</h4>
															<small>English, Hindi</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
												<div
													class="st_calender_row_cont st_calender_row_cont2 st_calender_row_cont_last float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up3.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>The Last Horizon</h4>
															<small>English, Tamil, Telugu</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
											</div>
										</div>
										<div id="menu3" class="tab-pane fade">
											<div class="st_calender_contant_main_wrapper float_left">
												<div class="st_calender_row_cont float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up4.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Shadow Realm</h4>
															<small>English, Hindi, Malayalam</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">10:00 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up5.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Crimson Sky</h4>
															<small>English, Punjabi</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up6.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Silent Echo</h4>
															<small>English, Hindi, Kannada</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up7.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Midnight Chase</h4>
															<small>English, Tamil</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
														</ul>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up8.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Golden Hour</h4>
															<small>English, Hindi, Bengali</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up1.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Aquaman</h4>
															<small>English, Hindi, Tamil</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up2.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Busting Car</h4>
															<small>English, Hindi</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
												<div class="st_calender_row_cont st_calender_row_cont2 float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up3.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>The Last Horizon</h4>
															<small>English, Tamil, Telugu</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div
													class="st_calender_row_cont st_calender_row_cont2 st_calender_row_cont_last float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up4.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Shadow Realm</h4>
															<small>English, Hindi, Malayalam</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="#">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
											</div>
										</div>
										<div id="menu4" class="tab-pane fade">
											<div class="st_calender_contant_main_wrapper float_left">
												<div class="st_calender_row_cont float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up5.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Crimson Sky</h4>
															<small>English, Punjabi</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">10:00 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div
													class="st_calender_row_cont st_calender_row_cont2 st_calender_row_cont_last float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up6.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Silent Echo</h4>
															<small>English, Hindi, Kannada</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
											</div>
										</div>
										<div id="menu5" class="tab-pane fade">
											<div class="st_calender_contant_main_wrapper float_left">
												<div class="st_calender_row_cont float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up7.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Midnight Chase</h4>
															<small>English, Tamil</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">10:00 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div
													class="st_calender_row_cont st_calender_row_cont2 st_calender_row_cont_last float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up8.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Golden Hour</h4>
															<small>English, Hindi, Bengali</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
											</div>
										</div>
										<div id="menu6" class="tab-pane fade">
											<div class="st_calender_contant_main_wrapper float_left">
												<div class="st_calender_row_cont float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up1.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Aquaman</h4>
															<small>English, Hindi, Tamil</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">10:00 PM</a>
															</li>
														</ul>
													</div>
												</div>
												<div
													class="st_calender_row_cont st_calender_row_cont2 st_calender_row_cont_last float_left">
													<div class="st_calender_asc">
														<img class="st_calen_movie_poster" src="{{ asset('front/images/content/up2.jpg') }}" alt="movie_img">
														</div>
													<div class="st_calen_asc_tecket_time_select">
														<div class="st_calen_movie_info">
															<h4>Busting Car</h4>
															<small>English, Hindi</small>
														</div>
													<ul>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">11:30 AM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">02:45 PM</a>
															</li>
															<li> <span>
																	<h4>Rs.160.00</h4>
																	<p class="asc_pera1">Executive</p>
																	<p class="asc_pera2">Filling Fast</p>
																</span>
																<a href="{{ route('seat-booking') }}">06:30 PM</a>
															</li>
														</ul>
														<p class="asc_bottom_pera">Cancellation Available</p>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- st slider sidebar wrapper End -->

@endsection
