@extends('front.layout.app')

@section('title', 'Movie Pro Responsive HTML Template')

@push('meta')
	<link rel="stylesheet" type="text/css" href="{{ asset('front/css/seat.css') }}" />
@endpush

@section('content')
	<!-- st top header Start -->
	<div class="st_bt_top_header_wrapper float_left">
		<div class="container container_seat">
			<div class="row">
				<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
					<div class="st_bt_top_back_btn st_bt_top_back_btn_seatl float_left"> <a href="{{ route('showtime') }}"><i
								class="fas fa-long-arrow-alt-left"></i> &nbsp;Back</a>
					</div>
					<div class="cc_ps_quantily_info cc_ps_quantily_info_tecket">
						<p>Select Ticket</p>
						<div class="select_number">
							<button onclick="changeQty(1); return false;" class="increase"><i class="fa fa-plus"></i>
							</button>
							<input type="text" name="quantity" value="1" size="2" id="input-quantity"
								class="form-control" />
							<button onclick="changeQty(0); return false;" class="decrease"><i class="fa fa-minus"></i>
							</button>
						</div>
						<input type="hidden" name="product_id" />
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
					<div class="st_bt_top_center_heading st_bt_top_center_heading_seat_book_page float_left">
						<h3>Aquaman - English - (2:47)</h3>
						<h4>Today, 19 Dec, 10:00 PM</h4>
					</div>
				</div>
				<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
					<div class="st_bt_top_close_btn st_bt_top_close_btn2 float_left"> <a href="#"><i
								class="fa fa-times"></i></a>
					</div>
					<div class="st_seatlay_btn float_left"> <a href="#" data-toggle="modal" data-target="#mcSnackModal">Proceed to Pay</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- st top header Start -->
	<!-- st seat Layout Start -->
	<div class="st_seatlayout_main_wrapper float_left">
		<div class="container container_seat">
			<div class="st_seat_lay_heading float_left">
				<h3>Ariesplex SL Cinemas</h3>
			</div>
			<div class="st_seat_full_container">
				<div class="st_seat_lay_economy_wrapper float_left">
					<div class="screen">
						<img src="{{ asset('front/images/content/screen.png') }}">
					</div>
					<div class="st_seat_lay_economy_heading float_left">
						<h3>Economy</h3>
					</div>
					<div class="st_seat_lay_row float_left">
						<ul>
							<li class="st_seat_heading_row">D</li>
							<li class="seat_disable">
								<input type="checkbox" id="c1" name="cb">
								<label for="c1"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c2" name="cb" placeholder="1">
								<label for="c2"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c3" name="cb">
								<label for="c3"></label>
							</li>
							<li> <span>Pay Rs.790.00</sp2an>
									<input type="checkbox" id="c4" name="cb">
									<label for="c4"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c5" name="cb">
								<label for="c5"></label>
							</li>
						</ul>
						<ul class="st_eco_second_row">
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c6" name="cb">
								<label for="c6"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c7" name="cb" placeholder="1">
								<label for="c7"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c8" name="cb">
								<label for="c8"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c9" name="cb">
								<label for="c9"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c10" name="cb">
								<label for="c10"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c11" name="cb">
								<label for="c11"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c12" name="cb">
								<label for="c12"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c13" name="cb">
								<label for="c13"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c14" name="cb">
								<label for="c14"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c15" name="cb">
								<label for="c15"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c16" name="cb">
								<label for="c16"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c17" name="cb">
								<label for="c17"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c18" name="cb">
								<label for="c18"></label>
							</li>
						</ul>
						<ul class="st_eco_second_row">
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c19" name="cb">
								<label for="c19"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c20" name="cb" placeholder="1">
								<label for="c20"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c21" name="cb">
								<label for="c21"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c22" name="cb">
								<label for="c22"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c23" name="cb">
								<label for="c23"></label>
							</li>
						</ul>
					</div>
				</div>
				<div class="st_seat_lay_economy_wrapper st_seat_lay_economy_wrapperexicutive float_left">
					<div class="st_seat_lay_economy_heading float_left">
						<h3>Executive + 3d glasss - rs 190.00</h3>
					</div>
					<div class="st_seat_lay_row float_left">
						<ul>
							<li class="st_seat_heading_row">C</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c24" name="cb">
								<label for="c24"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c25" name="cb" placeholder="1">
								<label for="c25"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c26" name="cb">
								<label for="c26"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c27" name="cb">
								<label for="c27"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c28" name="cb">
								<label for="c28"></label>
							</li>
						</ul>
						<ul class="st_eco_second_row">
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c29" name="cb">
								<label for="c29"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c30" name="cb" placeholder="1">
								<label for="c30"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c31" name="cb">
								<label for="c31"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c32" name="cb">
								<label for="c32"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c33" name="cb">
								<label for="c33"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c34" name="cb">
								<label for="c34"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c35" name="cb">
								<label for="c35"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c36" name="cb">
								<label for="c36"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c37" name="cb">
								<label for="c37"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c38" name="cb">
								<label for="c38"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c39" name="cb">
								<label for="c39"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c40" name="cb">
								<label for="c40"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c41" name="cb">
								<label for="c41"></label>
							</li>
						</ul>
						<ul class="st_eco_second_row">
							<li class="seat_disable">
								<input type="checkbox" id="c42" name="cb">
								<label for="c42"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c43" name="cb" placeholder="1">
								<label for="c43"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c44" name="cb">
								<label for="c44"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c45" name="cb">
								<label for="c45"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c46" name="cb">
								<label for="c46"></label>
							</li>
						</ul>
					</div>
					<div class="st_seat_lay_row float_left">
						<ul>
							<li class="st_seat_heading_row">B</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c47" name="cb">
								<label for="c47"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c48" name="cb" placeholder="1">
								<label for="c48"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c49" name="cb">
								<label for="c49"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c50" name="cb">
								<label for="c50"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c51" name="cb">
								<label for="c51"></label>
							</li>
						</ul>
						<ul class="st_eco_second_row">
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c52" name="cb">
								<label for="c52"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c53" name="cb" placeholder="1">
								<label for="c53"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c54" name="cb">
								<label for="c54"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c55" name="cb">
								<label for="c55"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c56" name="cb">
								<label for="c56"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c57" name="cb">
								<label for="c57"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c58" name="cb">
								<label for="c58"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c59" name="cb">
								<label for="c59"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c60" name="cb">
								<label for="c60"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c61" name="cb">
								<label for="c61"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c62" name="cb">
								<label for="c62"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c63" name="cb">
								<label for="c63"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c64" name="cb">
								<label for="c64"></label>
							</li>
						</ul>
						<ul class="st_eco_second_row">
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c65" name="cb">
								<label for="c65"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c66" name="cb" placeholder="1">
								<label for="c66"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c67" name="cb">
								<label for="c67"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c68" name="cb">
								<label for="c68"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c69" name="cb">
								<label for="c69"></label>
							</li>
						</ul>
					</div>
					<div class="st_seat_lay_row float_left">
						<ul>
							<li class="st_seat_heading_row">A</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c70" name="cb">
								<label for="c70"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c71" name="cb" placeholder="1">
								<label for="c71"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c72" name="cb">
								<label for="c72"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c73" name="cb">
								<label for="c73"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c74" name="cb">
								<label for="c74"></label>
							</li>
						</ul>
						<ul class="st_eco_second_row">
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c75" name="cb">
								<label for="c75"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c76" name="cb" placeholder="1">
								<label for="c76"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c77" name="cb">
								<label for="c77"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c78" name="cb">
								<label for="c78"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c79" name="cb">
								<label for="c79"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c80" name="cb">
								<label for="c80"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c81" name="cb">
								<label for="c81"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c82" name="cb">
								<label for="c82"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c83" name="cb">
								<label for="c83"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c84" name="cb">
								<label for="c84"></label>
							</li>
							<li class="seat_disable">
								<input type="checkbox" id="c85" name="cb">
								<label for="c85"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c86" name="cb">
								<label for="c86"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c87" name="cb">
								<label for="c87"></label>
							</li>
						</ul>
						<ul class="st_eco_second_row">
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c88" name="cb">
								<label for="c88"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c89" name="cb" placeholder="1">
								<label for="c89"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c90" name="cb">
								<label for="c90"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c91" name="cb">
								<label for="c91"></label>
							</li>
							<li> <span>Pay Rs.790.00</span>
								<input type="checkbox" id="c92" name="cb">
								<label for="c92"></label>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- st seat Layout End -->

	<!-- st snack popup Start -->
	<style>
		#mcSnackModal .modal-dialog{ max-width:460px; }
		#mcSnackModal .modal-content{ padding:0; border:none; border-radius:16px; overflow:hidden; box-shadow:0 25px 60px rgba(0,0,0,0.35); }
		#mcSnackModal .close{ position:absolute; top:14px; right:16px; font-size:22px; color:#fff; opacity:0.9; text-shadow:none; z-index:2; }
		#mcSnackModal .close:hover{ opacity:1; }
		.mc_snack_head{ background:linear-gradient(120deg, red, #f7931d, #932990); padding:28px 30px 22px; text-align:center; }
		.mc_snack_head h3{ color:#fff; font-size:20px; font-weight:700; margin:0; }
		.mc_snack_head p{ color:rgba(255,255,255,0.85); font-size:13px; margin:6px 0 0; }
		.mc_snack_body{ padding:20px 24px; max-height:340px; overflow-y:auto; }
		.mc_snack_item{ display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 8px; border-bottom:1px solid #eee; border-radius:10px; }
		.mc_snack_item:last-child{ border-bottom:none; }
		.mc_snack_item_info{ display:flex; align-items:center; gap:12px; }
		.mc_snack_item_info img{ width:46px; height:46px; object-fit:cover; border-radius:8px; }
		.mc_snack_item_info h5{ font-size:14px; font-weight:700; color:#222; margin:0 0 4px; }
		.mc_snack_item_info span{ font-size:13px; color:#a43d82; font-weight:600; }
		.mc_snack_qty{ display:flex; align-items:center; gap:6px; }
		.mc_snack_qty button{ position:static; display:flex; align-items:center; justify-content:center; width:28px; height:28px; border-radius:50%; border:1px solid #ddd; background:#f9f9fb; color:#333; font-size:15px; line-height:1; padding:0; cursor:pointer; transition:all 0.3s; }
		.mc_snack_qty button:hover{ background:linear-gradient(120deg, red, #f7931d, #932990); color:#fff; border-color:transparent; }
		.mc_snack_qty input{ width:32px; height:28px; text-align:center; border:1px solid #ddd; border-radius:6px; font-size:13px; padding:0; }
		.mc_snack_footer{ display:flex; align-items:center; justify-content:space-between; gap:16px; padding:18px 24px; border-top:1px solid #eee; background:#fafafa; }
		.mc_snack_total{ font-size:14px; font-weight:700; color:#222; }
		.mc_snack_total span{ color:#a43d82; }
		.mc_snack_pay_btn{ background:linear-gradient(120deg, red, #f7931d, #932990); color:#fff !important; font-size:13px; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; padding:12px 22px; border-radius:10px; transition:opacity 0.3s; }
		.mc_snack_pay_btn:hover{ opacity:0.9; }
	</style>
	<div class="modal fade" id="mcSnackModal" role="dialog">
		<div class="modal-dialog">
			<div class="modal-content">
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<div class="mc_snack_head">
					<h3>Add Snacks & Beverages</h3>
					<p>Enhance your movie experience</p>
				</div>
				<div class="mc_snack_body">
					<div class="mc_snack_item">
						<div class="mc_snack_item_info">
							<img src="{{ asset('front/images/content/fast-food.png') }}" alt="snack">
							<div>
								<h5>Popcorn (Large)</h5>
								<span>Rs.250.00</span>
							</div>
						</div>
						<div class="mc_snack_qty">
							<button type="button" onclick="mcChangeSnackQty(this, 0); return false;" class="mc_snack_decrease">&minus;</button>
							<input type="text" value="0" size="2" class="form-control mc_snack_input" data-price="250" readonly>
							<button type="button" onclick="mcChangeSnackQty(this, 1); return false;" class="mc_snack_increase">+</button>
						</div>
					</div>
					<div class="mc_snack_item">
						<div class="mc_snack_item_info">
							<img src="{{ asset('front/images/content/fast-food.png') }}" alt="snack">
							<div>
								<h5>Popcorn (Small)</h5>
								<span>Rs.150.00</span>
							</div>
						</div>
						<div class="mc_snack_qty">
							<button type="button" onclick="mcChangeSnackQty(this, 0); return false;" class="mc_snack_decrease">&minus;</button>
							<input type="text" value="0" size="2" class="form-control mc_snack_input" data-price="150" readonly>
							<button type="button" onclick="mcChangeSnackQty(this, 1); return false;" class="mc_snack_increase">+</button>
						</div>
					</div>
					<div class="mc_snack_item">
						<div class="mc_snack_item_info">
							<img src="{{ asset('front/images/content/bill.png') }}" alt="snack">
							<div>
								<h5>Coca-Cola (500ml)</h5>
								<span>Rs.120.00</span>
							</div>
						</div>
						<div class="mc_snack_qty">
							<button type="button" onclick="mcChangeSnackQty(this, 0); return false;" class="mc_snack_decrease">&minus;</button>
							<input type="text" value="0" size="2" class="form-control mc_snack_input" data-price="120" readonly>
							<button type="button" onclick="mcChangeSnackQty(this, 1); return false;" class="mc_snack_increase">+</button>
						</div>
					</div>
					<div class="mc_snack_item">
						<div class="mc_snack_item_info">
							<img src="{{ asset('front/images/content/ticket.png') }}" alt="snack">
							<div>
								<h5>Nachos with Cheese</h5>
								<span>Rs.220.00</span>
							</div>
						</div>
						<div class="mc_snack_qty">
							<button type="button" onclick="mcChangeSnackQty(this, 0); return false;" class="mc_snack_decrease">&minus;</button>
							<input type="text" value="0" size="2" class="form-control mc_snack_input" data-price="220" readonly>
							<button type="button" onclick="mcChangeSnackQty(this, 1); return false;" class="mc_snack_increase">+</button>
						</div>
					</div>
					<div class="mc_snack_item">
						<div class="mc_snack_item_info">
							<img src="{{ asset('front/images/content/fast-food.png') }}" alt="snack">
							<div>
								<h5>Popcorn + Coke Combo</h5>
								<span>Rs.350.00</span>
							</div>
						</div>
						<div class="mc_snack_qty">
							<button type="button" onclick="mcChangeSnackQty(this, 0); return false;" class="mc_snack_decrease">&minus;</button>
							<input type="text" value="0" size="2" class="form-control mc_snack_input" data-price="350" readonly>
							<button type="button" onclick="mcChangeSnackQty(this, 1); return false;" class="mc_snack_increase">+</button>
						</div>
					</div>
				</div>
				<div class="mc_snack_footer">
					<div class="mc_snack_total">Total: <span id="mcSnackTotal">Rs.0.00</span></div>
					<a href="{{ route('booking-type') }}" class="mc_snack_pay_btn">Proceed to Pay</a>
				</div>
			</div>
		</div>
	</div>
	<!-- st snack popup End -->
@endsection

@push('scripts')
	<script>
		//* Isotope js
		function protfolioIsotope() {
			if ($('.st_fb_filter_left_box_wrapper').length) {
				// Activate isotope in container
				$(".protfoli_inner, .portfoli_inner").imagesLoaded(function () {
					$(".protfoli_inner, .portfoli_inner").isotope({
						layoutMode: 'masonry',
					});
				});

				// Add isotope click function
				$(".protfoli_filter li").on('click', function () {
					$(".protfoli_filter li").removeClass("active");
					$(this).addClass("active");
					var selector = $(this).attr("data-filter");
					$(".protfoli_inner, .portfoli_inner").isotope({
						filter: selector,
						animationOptions: {
							duration: 450,
							easing: "linear",
							queue: false,
						}
					});
					return false;
				});
			};
		};
		protfolioIsotope();

		function changeQty(increase) {
			var qty = parseInt($('.select_number').find("input").val());
			if (!isNaN(qty)) {
				qty = increase ? qty + 1 : (qty > 1 ? qty - 1 : 1);
				$('.select_number').find("input").val(qty);
			} else {
				$('.select_number').find("input").val(1);
			}
		}

		// Keep "Select Ticket" quantity in sync with the seats the customer selects:
		// +1 for every seat checked, -1 for every seat unchecked.
		$('.st_seat_full_container li:not(.seat_disable) input[type="checkbox"]').on('change', function () {
			var selectedSeats = $('.st_seat_full_container li:not(.seat_disable) input[type="checkbox"]:checked').length;
			$('#input-quantity').val(selectedSeats > 0 ? selectedSeats : 1);
		});

		// Snack popup: +/- quantity per item and running total
		function mcChangeSnackQty(btn, increase) {
			var $input = $(btn).closest('.mc_snack_qty').find('.mc_snack_input');
			var qty = parseInt($input.val()) || 0;
			qty = increase ? qty + 1 : Math.max(0, qty - 1);
			$input.val(qty);
			mcUpdateSnackTotal();
		}

		function mcUpdateSnackTotal() {
			var total = 0;
			$('.mc_snack_input').each(function () {
				var qty = parseInt($(this).val()) || 0;
				var price = parseFloat($(this).data('price')) || 0;
				total += qty * price;
			});
			$('#mcSnackTotal').text('Rs.' + total.toFixed(2));
		}
	</script>
@endpush
