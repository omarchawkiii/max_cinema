@extends('front.layout.app')

@section('title', 'Contact-Us')

@section('content')
	<!-- prs title wrapper Start -->
	<div class="prs_title_main_sec_wrapper">
		<div class="prs_title_img_overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="prs_title_heading_wrapper">
						<h2>Contact Us</h2>
						<ul>
							<li><a href="{{ route('home') }}">Home</a>
							</li>
							<li>&nbsp;&nbsp; >&nbsp;&nbsp; Contact Us</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- prs title wrapper End -->
	<!-- prs contact form wrapper Start -->
	<style>
		.prs_contact_form_main_wrapper2{ padding:80px 0; }
		.prs_contact_form_card{ background:#fff; border-radius:16px; box-shadow:0 8px 26px rgba(0,0,0,0.08); padding:36px; }
		.prs_contact_form_card h2{ font-size:26px; font-weight:800; margin:0 0 26px; color:#1a1a1a; }

		.prs_contact_input_wrapper select{ width:100%; height:50px; background:#ffffff; box-shadow:0px 1px 3px 0px rgba(0,0,0,0.10); border:0; padding-left:20px; padding-right:20px; color:rgba(0,0,0,0.6); font-size:14px; -webkit-appearance:none; -moz-appearance:none; appearance:none; background-image:url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' width='14' height='14'%3E%3Cpath fill='%23999' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 18px center; transition:all 0.5s; }
		.prs_contact_input_wrapper select:hover, .prs_contact_input_wrapper select:focus{ box-shadow:0px 1px 20px 0px rgba(0,0,0,0.10); outline:none; }
		.prs_contact_input_wrapper select option[value="urgent"]{ color:#e02020; font-weight:700; }

		.prs_captcha_row{ display:flex; align-items:center; gap:14px; flex-wrap:wrap; }
		.prs_captcha_box{ display:flex; align-items:center; gap:10px; background:#f5f5f7; border-radius:10px; padding:0 18px; height:50px; font-size:17px; font-weight:800; color:#333; letter-spacing:1px; user-select:none; }
		.prs_captcha_box .prs_captcha_refresh{ cursor:pointer; color:#932990; font-size:15px; margin-left:6px; }
		.prs_captcha_input{ flex:1; min-width:140px; }
		.prs_captcha_input input{ width:100%; height:50px; background:#ffffff; box-shadow:0px 1px 3px 0px rgba(0,0,0,0.10); border:0; padding-left:20px; transition:all 0.5s; }
		.prs_captcha_input input:hover, .prs_captcha_input input:focus{ box-shadow:0px 1px 20px 0px rgba(0,0,0,0.10); outline:none; }
		.prs_captcha_note{ font-size:12px; color:#999; margin-top:8px; float:left; width:100%; }
		.prs_form_status{ float:left; width:100%; margin-top:18px; font-size:13px; font-weight:700; display:none; }
		.prs_form_status.prs_form_status_ok{ color:#2e9e4f; }
		.prs_form_status.prs_form_status_err{ color:#e02020; }

		.prs_office_info_card{ background:linear-gradient(135deg, red, #f7931d, #932990); border-radius:16px; padding:34px; color:#fff; height:100%; }
		.prs_office_info_card h3{ font-size:20px; font-weight:800; margin:0 0 4px; color:#fff; text-transform:uppercase; }
		.prs_office_info_card .prs_office_entity{ font-size:13px; color:rgba(255,255,255,0.8); margin-bottom:24px; display:block; }
		.prs_office_detail_list{ list-style:none; margin:0; padding:0; }
		.prs_office_detail_list li{ display:flex; align-items:flex-start; gap:14px; margin-bottom:20px; font-size:14px; line-height:22px; color:rgba(255,255,255,0.9); }
		.prs_office_detail_list li i{ font-size:16px; margin-top:2px; flex-shrink:0; width:18px; text-align:center; color:#fff; }
		.prs_office_detail_list li a{ color:#fff; }
		.prs_office_detail_list li a:hover{ text-decoration:underline; }

		@media (max-width: 991px){
			.prs_office_info_card{ margin-top:30px; }
		}
	</style>
	<div class="prs_contact_form_main_wrapper2">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
					<div class="prs_contact_form_card">
						<h2>Send Us a Message</h2>
						<form id="prsContactForm">
							<div class="row">
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
									<div class="prs_contact_input_wrapper" style="margin-top:0;">
										<select name="subject" id="prsSubject" class="require" required>
											<option value="" selected disabled>Select a Subject</option>
											<option value="urgent">Urgent – Booking Issues</option>
											<option value="corporate">Corporate Bookings &amp; Events</option>
											<option value="feedback">Feedback &amp; Complaints</option>
											<option value="advertising">Advertising</option>
										</select>
									</div>
								</div>
								<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
									<div class="prs_contact_input_wrapper">
										<input name="full_name" type="text" class="require" placeholder="Name" required>
									</div>
								</div>
								<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
									<div class="prs_contact_input_wrapper">
										<input name="phone" type="tel" class="require" placeholder="Phone Number" required>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
									<div class="prs_contact_input_wrapper">
										<input name="email" type="email" class="require" data-valid="email" data-error="Email should be valid." placeholder="Email" required>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
									<div class="prs_contact_input_wrapper">
										<textarea name="message" class="require" rows="6" placeholder="Inquiry Message" required></textarea>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
									<div class="prs_contact_input_wrapper">
										<div class="prs_captcha_row">
											<div class="prs_captcha_box">
												<span id="prsCaptchaQuestion">? + ? =</span>
												<i class="fa fa-refresh prs_captcha_refresh" id="prsCaptchaRefresh" title="Get a new code"></i>
											</div>
											<div class="prs_captcha_input">
												<input type="text" id="prsCaptchaAnswer" placeholder="Enter the answer" autocomplete="off" required>
											</div>
										</div>
										<span class="prs_captcha_note">This helps us make sure you're not a robot.</span>
									</div>
								</div>
								<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
									<div class="prs_contact_input_wrapper prs_contact_input_wrapper2">
										<ul>
											<li>
												<button type="submit" class="submitForm">Submit</button>
											</li>
										</ul>
										<div class="prs_form_status" id="prsFormStatus"></div>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
					<div class="prs_office_info_card">
						<h3>Max Cinemas Corporate Office</h3>
						<span class="prs_office_entity">Max Cinemas Sdn Bhd (1319308-A)</span>
						<ul class="prs_office_detail_list">
							<li><i class="fa fa-map-marker"></i> <span>No. 17, Jalan Puteri 7/15, Bandar Puteri, 47100 Puchong, Selangor, Malaysia.</span></li>
							<li><i class="fa fa-phone"></i> <a href="tel:+60380664263">603-8066 4263</a></li>
							<li><i class="fa fa-envelope"></i> <a href="mailto:customercare@maxcinemas.com.my">customercare@maxcinemas.com.my</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script>
		(function(){
			function randInt(min, max){ return Math.floor(Math.random() * (max - min + 1)) + min; }
			var a, b;
			function newCaptcha(){
				a = randInt(1, 9);
				b = randInt(1, 9);
				document.getElementById('prsCaptchaQuestion').textContent = a + ' + ' + b + ' =';
				document.getElementById('prsCaptchaAnswer').value = '';
			}
			document.addEventListener('DOMContentLoaded', function(){
				newCaptcha();
				document.getElementById('prsCaptchaRefresh').addEventListener('click', newCaptcha);
				document.getElementById('prsContactForm').addEventListener('submit', function(e){
					e.preventDefault();
					var status = document.getElementById('prsFormStatus');
					var answer = parseInt(document.getElementById('prsCaptchaAnswer').value, 10);
					if (answer !== (a + b)) {
						status.textContent = "That answer doesn't look right — please try the code again.";
						status.className = 'prs_form_status prs_form_status_err';
						status.style.display = 'block';
						newCaptcha();
						return;
					}
					// NOTE for developer: wire this up to the real submission endpoint.
					status.textContent = "Thanks — your message has been received. We'll be in touch shortly.";
					status.className = 'prs_form_status prs_form_status_ok';
					status.style.display = 'block';
					this.reset();
					newCaptcha();
				});
			});
		})();
	</script>
	<!-- prs contact form wrapper End -->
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

@push('scripts')
	<script src="{{ asset('front/js/jquery.countTo.js') }}"></script>
	<script src="{{ asset('front/js/jquery.inview.min.js') }}"></script>
	<script src="{{ asset('front/js/jquery.shuffle.min.js') }}"></script>
	<script src="{{ asset('front/js/contact_form.js') }}"></script>
@endpush
