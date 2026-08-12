@extends('back.layout.app')

@section('title', 'Promo Codes')

@push('meta')
	<link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/sweetalert2/sweetalert2.css') }}">
@endpush

@section('content')
	<div class="d-flex justify-content-between align-items-center mb-4">
		<h4 class="mb-0">Promo Codes</h4>
		<button type="button" class="btn btn-primary" id="btnAddPromotion" data-bs-toggle="modal" data-bs-target="#promotionModal">
			<i class="icon-base ri ri-add-line me-1"></i> Add New Promo Code
		</button>
	</div>

	<div class="card">
		<div class="table-responsive text-nowrap">
			<table class="table">
				<thead>
					<tr>
						<th>Code</th>
						<th>Discount</th>
						<th>Valid From</th>
						<th>Valid To</th>
						<th>Max Uses</th>
						<th>Used</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody class="table-border-bottom-0" id="promotionsTableBody">
					@include('back.promotions._rows', ['promotions' => $promotions])
				</tbody>
			</table>
		</div>
	</div>

	<!-- Add / Edit Promotion Modal -->
	<div class="modal fade" id="promotionModal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-simple">
			<div class="modal-content">
				<div class="modal-body p-4">
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					<div class="text-center mb-4">
						<h4 class="mb-0" id="promotionModalTitle">Add New Promo Code</h4>
					</div>

					<form id="promotionForm">
						@csrf

						<div class="row g-4">
							<div class="col-12">
								<div class="form-floating form-floating-outline">
									<input type="text" id="promotionCode" name="code" class="form-control" placeholder="SUMMER2026" required>
									<label for="promotionCode">Promo Code</label>
								</div>
							</div>

							<div class="col-12 col-md-6">
								<div class="form-floating form-floating-outline">
									<select id="promotionDiscountType" name="discount_type" class="form-select" required>
										<option value="percent">Percentage (%)</option>
										<option value="fixed">Fixed Amount</option>
									</select>
									<label for="promotionDiscountType">Discount Type</label>
								</div>
							</div>

							<div class="col-12 col-md-6">
								<div class="form-floating form-floating-outline">
									<input type="number" step="0.01" min="0" id="promotionValue" name="value" class="form-control" placeholder="10" required>
									<label for="promotionValue" id="promotionValueLabel">Discount Value (%)</label>
								</div>
								<small class="text-muted" id="promotionValueHint">Enter a percentage between 0 and 100.</small>
							</div>

							<div class="col-12 col-md-6">
								<div class="form-floating form-floating-outline">
									<input type="date" id="promotionValidFrom" name="valid_from" class="form-control">
									<label for="promotionValidFrom">Valid From</label>
								</div>
							</div>

							<div class="col-12 col-md-6">
								<div class="form-floating form-floating-outline">
									<input type="date" id="promotionValidTo" name="valid_to" class="form-control">
									<label for="promotionValidTo">Valid To</label>
								</div>
							</div>

							<div class="col-12">
								<div class="form-floating form-floating-outline">
									<input type="number" min="1" id="promotionMaxUses" name="max_uses" class="form-control" placeholder="100">
									<label for="promotionMaxUses">Max Uses (optional)</label>
								</div>
							</div>
						</div>

						<div class="d-flex justify-content-center mt-5">
							<button type="submit" class="btn btn-primary me-3" id="promotionFormSubmit">Save</button>
							<button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
@endsection

@push('scripts')
	<script src="{{ asset('backend/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
	<script>
		$(function () {
			const promotionsTableBody = $('#promotionsTableBody');
			const promotionModalEl = document.getElementById('promotionModal');
			const promotionModal = bootstrap.Modal.getOrCreateInstance(promotionModalEl);
			const promotionForm = $('#promotionForm');
			const promotionSubmitBtn = $('#promotionFormSubmit');
			const promotionModalTitle = $('#promotionModalTitle');
			const discountTypeSelect = $('#promotionDiscountType');
			const valueInput = $('#promotionValue');
			const valueLabel = $('#promotionValueLabel');
			const valueHint = $('#promotionValueHint');
			const csrfToken = $('input[name="_token"]', promotionForm).val();

			const rowsUrl = '{{ route('admin.promotions.rows') }}';
			const storeUrl = '{{ route('admin.promotions.store') }}';

			// Holds the URL to submit to and the HTTP verb, updated when
			// switching between "create" and "edit" mode.
			let submitUrl = storeUrl;
			let submitMethod = 'POST';

			const swalButtonClasses = {
				confirmButton: 'btn btn-primary waves-effect waves-light me-3',
				cancelButton: 'btn btn-outline-secondary waves-effect',
			};

			function showSuccess(message) {
				Swal.fire({
					icon: 'success',
					title: 'Done!',
					text: message,
					position: 'center',
					timer: 2500,
					timerProgressBar: true,
					customClass: { confirmButton: swalButtonClasses.confirmButton },
					buttonsStyling: false,
				});
			}

			function showErrors(jqXHR) {
				const errors = jqXHR.responseJSON && jqXHR.responseJSON.errors;
				const message = errors
					? Object.values(errors).flat().join('<br>')
					: 'Something went wrong. Please try again.';

				Swal.fire({
					icon: 'error',
					title: 'Oops...',
					html: message,
					position: 'center',
					customClass: swalButtonClasses,
					buttonsStyling: false,
				});
			}

			// Disables a button and swaps its content for a spinner while an
			// AJAX request is in flight, to prevent double-clicks / double submits.
			function setLoading(button, loading, loadingText) {
				if (loading) {
					// Strip any leftover node-waves ripple element before storing the
					// original markup, otherwise it gets "frozen" back in place once
					// restored and stays visible as a faint patch under the button.
					const clone = button.clone();
					clone.find('.waves-ripple').remove();
					button.data('original-html', clone.html());

					button
						.prop('disabled', true)
						.html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>' + (loadingText || 'Loading...'));
				} else {
					button.prop('disabled', false).html(button.data('original-html'));
				}
			}

			function refreshTable() {
				return $.get(rowsUrl).done(function (html) {
					promotionsTableBody.html(html);
				});
			}

			function updateValueHint() {
				if (discountTypeSelect.val() === 'percent') {
					valueLabel.text('Discount Value (%)');
					valueHint.text('Enter a percentage between 0 and 100.');
					valueInput.attr('max', 100);
				} else {
					valueLabel.text('Discount Value');
					valueHint.text('Enter a fixed discount amount.');
					valueInput.removeAttr('max');
				}
			}

			discountTypeSelect.on('change', updateValueHint);

			// Reset the modal to "create" mode whenever it is opened via the "Add New" button.
			$('#btnAddPromotion').on('click', function () {
				submitUrl = storeUrl;
				submitMethod = 'POST';
				promotionModalTitle.text('Add New Promo Code');
				promotionForm[0].reset();
				updateValueHint();
			});

			// Populate the modal with the row's data when an "Edit" button is clicked.
			// Delegated on the table body so it also works for rows added after an AJAX refresh.
			promotionsTableBody.on('click', '.btn-edit-promotion', function () {
				const button = $(this);

				submitUrl = button.data('update-url');
				submitMethod = 'PUT';
				promotionModalTitle.text('Edit Promo Code');

				$('#promotionCode').val(button.data('code'));
				discountTypeSelect.val(button.data('discount-type'));
				valueInput.val(button.data('value'));
				$('#promotionValidFrom').val(button.data('valid-from') || '');
				$('#promotionValidTo').val(button.data('valid-to') || '');
				$('#promotionMaxUses').val(button.data('max-uses') || '');

				updateValueHint();
			});

			// Create / update a promo code without reloading the page.
			promotionForm.on('submit', function (event) {
				event.preventDefault();

				if (promotionSubmitBtn.prop('disabled')) {
					return;
				}

				setLoading(promotionSubmitBtn, true, 'Saving...');

				$.ajax({
					url: submitUrl,
					method: submitMethod,
					dataType: 'json',
					data: promotionForm.serialize(),
					headers: { 'X-CSRF-TOKEN': csrfToken },
				})
					.done(function (response) {
						promotionModal.hide();
						refreshTable();
						showSuccess(response.message || 'Promo code saved successfully.');
					})
					.fail(function (jqXHR) {
						showErrors(jqXHR);
					})
					.always(function () {
						setLoading(promotionSubmitBtn, false);
					});
			});

			// Delete a promo code without reloading the page.
			// Delegated on the table body so it also works for rows added after an AJAX refresh.
			promotionsTableBody.on('click', '.btn-delete-promotion', function () {
				const button = $(this);

				if (button.prop('disabled')) {
					return;
				}

				const deleteUrl = button.data('delete-url');

				Swal.fire({
					title: 'Are you sure?',
					text: 'This promo code will be permanently deleted.',
					icon: 'warning',
					position: 'center',
					showCancelButton: true,
					confirmButtonText: 'Yes, delete it!',
					cancelButtonText: 'Cancel',
					customClass: swalButtonClasses,
					buttonsStyling: false,
				}).then(function (result) {
					if (!result.isConfirmed) {
						return;
					}

					setLoading(button, true, '');

					$.ajax({
						url: deleteUrl,
						method: 'DELETE',
						dataType: 'json',
						headers: { 'X-CSRF-TOKEN': csrfToken },
					})
						.done(function (response) {
							refreshTable();
							showSuccess(response.message || 'Promo code deleted successfully.');
						})
						.fail(function (jqXHR) {
							setLoading(button, false);
							showErrors(jqXHR);
						});
				});
			});

			updateValueHint();
		});
	</script>
@endpush
