@extends('front.layout.app')

@section('title', 'Cinemas')

@section('content')
	<!-- prs title wrapper Start -->
	<div class="prs_title_main_sec_wrapper">
		<div class="prs_title_img_overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_title_heading_wrapper">
						<h2>Cinemas</h2>
						<ul>
							<li><a href="{{ route('home') }}">Home</a>
							</li>
							<li>&nbsp;&nbsp; >&nbsp;&nbsp; Cinemas</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- prs title wrapper End -->
	<!-- prs cinemas list wrapper Start -->
	<style>
		.prs_cinema_list_main_wrapper{ padding:80px 0; }
		.prs_cinema_list_main_wrapper .prs_heading_section_wrapper{ margin-bottom:30px; }

		.prs_cinema_card{ display:flex; flex-wrap:wrap; background:#fff; border-radius:16px; box-shadow:0 8px 26px rgba(0,0,0,0.08); overflow:hidden; margin-bottom:32px; }
		.prs_cinema_card_info{ flex:1 1 380px; padding:34px; display:flex; flex-direction:column; }
		.prs_cinema_card_map{ flex:1 1 420px; min-height:340px; }
		.prs_cinema_card_map iframe{ width:100%; height:100%; min-height:340px; border:0; display:block; }

		.prs_cinema_name_tag{ display:inline-flex; align-items:center; gap:6px; padding:6px 14px; border-radius:20px; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:14px; background:rgba(147,41,144,0.12); color:#932990; width:fit-content; }
		.prs_cinema_card_info h3{ font-size:24px; font-weight:800; margin:0 0 18px; color:#1a1a1a; text-transform:uppercase; }

		.prs_cinema_detail_list{ list-style:none; margin:0 0 24px; padding:0; }
		.prs_cinema_detail_list li{ display:flex; align-items:flex-start; gap:14px; margin-bottom:16px; font-size:14px; line-height:22px; color:#555; }
		.prs_cinema_detail_list li i{ color:#f7931d; font-size:16px; margin-top:2px; flex-shrink:0; width:18px; text-align:center; }
		.prs_cinema_detail_list li a{ color:#555; transition:color 0.3s; }
		.prs_cinema_detail_list li a:hover{ color:#f7931d; }
		.prs_cinema_detail_list li strong{ color:#1a1a1a; }

		.prs_cinema_stats_row{ display:flex; gap:14px; margin-bottom:26px; flex-wrap:wrap; }
		.prs_cinema_stat_box{ flex:1; min-width:120px; background:#f7f7f9; border-radius:12px; padding:16px; text-align:center; }
		.prs_cinema_stat_box .prs_cinema_stat_num{ display:block; font-size:22px; font-weight:800; color:#932990; }
		.prs_cinema_stat_box .prs_cinema_stat_label{ display:block; font-size:11px; color:#888; text-transform:uppercase; letter-spacing:0.4px; margin-top:2px; }

		.prs_cinema_card_actions{ margin-top:auto; display:flex; flex-wrap:wrap; gap:14px; }
		.prs_btn_cinema_primary{ display:inline-flex; align-items:center; gap:8px; padding:12px 26px; border-radius:30px; background:linear-gradient(120deg, red, #f7931d, #932990); color:#fff !important; font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px; box-shadow:0 8px 18px rgba(147,41,144,0.3); border:none; transition:all 0.3s; }
		.prs_btn_cinema_primary:hover{ transform:translateY(-2px); box-shadow:0 12px 24px rgba(147,41,144,0.4); color:#fff !important; }
		.prs_btn_cinema_outline{ display:inline-flex; align-items:center; gap:8px; padding:12px 22px; border-radius:30px; border:1.5px solid #e2e2e2; color:#333 !important; font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:0.3px; transition:all 0.3s; }
		.prs_btn_cinema_outline:hover{ border-color:#f7931d; color:#f7931d !important; }

		@media (max-width: 767px){
			.prs_cinema_card_map{ min-height:280px; }
			.prs_cinema_card_map iframe{ min-height:280px; }
		}
	</style>
	<div class="prs_cinema_list_main_wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_heading_section_wrapper">
						<h2>Our Cinemas</h2>
					</div>
				</div>
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

					<!-- Cinema location card: duplicate this whole .prs_cinema_card block for each additional outlet -->
					<div class="prs_cinema_card">
						<div class="prs_cinema_card_info">
							<span class="prs_cinema_name_tag"><i class="fa fa-map-marker"></i> Sabah</span>
							<h3>MAX Cinemas Lahad Datu</h3>
							<ul class="prs_cinema_detail_list">
								<li><i class="fa fa-map-marker"></i> <span>No. 7986, G FL, Lot 6, Block E, Harbour Town Commercial Centre, 91000 Lahad Datu, Sabah, Malaysia.</span></li>
								<li><i class="fa fa-phone"></i> <a href="tel:+6089896110">089-896110</a></li>
								<li><i class="fa fa-envelope"></i> <a href="mailto:customercare@maxcinemas.com.my">customercare@maxcinemas.com.my</a></li>
							</ul>
							<div class="prs_cinema_stats_row">
								<div class="prs_cinema_stat_box">
									<span class="prs_cinema_stat_num">280</span>
									<span class="prs_cinema_stat_label">Seats</span>
								</div>
								<div class="prs_cinema_stat_box">
									<span class="prs_cinema_stat_num">4</span>
									<span class="prs_cinema_stat_label">Auditoriums</span>
								</div>
							</div>
							<div class="prs_cinema_card_actions">
								<a href="{{ route('showtime') }}" class="prs_btn_cinema_primary"><i class="fa fa-film"></i> View Showtime</a>
								<a href="https://www.google.com/maps/dir/?api=1&destination=No.%207986%2C%20G%20FL%2C%20Lot%206%2C%20Block%20E%2C%20Harbour%20Town%20Commercial%20Centre%2C%2091000%20Lahad%20Datu%2C%20Sabah%2C%20Malaysia" target="_blank" rel="noopener" class="prs_btn_cinema_outline"><i class="fa fa-location-arrow"></i> Get Directions</a>
							</div>
						</div>
						<div class="prs_cinema_card_map">
							<iframe src="https://www.google.com/maps?q=No.%207986%2C%20G%20FL%2C%20Lot%206%2C%20Block%20E%2C%20Harbour%20Town%20Commercial%20Centre%2C%2091000%20Lahad%20Datu%2C%20Sabah%2C%20Malaysia&output=embed" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
	<!-- prs cinemas list wrapper End -->
	<!-- prs Newsletter Wrapper Start -->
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
	<!-- prs Newsletter Wrapper End -->
@endsection
