@forelse ($promotions as $promotion)
	<tr data-row-id="{{ $promotion->id }}">
		<td><span class="fw-medium">{{ $promotion->code }}</span></td>
		<td>
			@if ($promotion->discount_type === 'percent')
				<span class="badge bg-label-info">{{ rtrim(rtrim(number_format($promotion->value, 2), '0'), '.') }}%</span>
			@else
				<span class="badge bg-label-success">{{ number_format($promotion->value, 2) }} (fixed)</span>
			@endif
		</td>
		<td>{{ $promotion->valid_from?->format('Y-m-d') ?? '—' }}</td>
		<td>{{ $promotion->valid_to?->format('Y-m-d') ?? '—' }}</td>
		<td>{{ $promotion->max_uses ?? 'Unlimited' }}</td>
		<td>{{ $promotion->used_count }}</td>
		<td>
			<button
				type="button"
				class="btn btn-icon btn-text-secondary rounded-pill btn-edit-promotion"
				data-bs-toggle="modal"
				data-bs-target="#promotionModal"
				data-id="{{ $promotion->id }}"
				data-code="{{ $promotion->code }}"
				data-discount-type="{{ $promotion->discount_type }}"
				data-value="{{ $promotion->value }}"
				data-valid-from="{{ $promotion->valid_from?->format('Y-m-d') }}"
				data-valid-to="{{ $promotion->valid_to?->format('Y-m-d') }}"
				data-max-uses="{{ $promotion->max_uses }}"
				data-update-url="{{ route('admin.promotions.update', $promotion) }}"
				title="Edit"
			>
				<i class="icon-base ri ri-edit-box-line"></i>
			</button>

			<button
				type="button"
				class="btn btn-icon btn-text-danger rounded-pill btn-delete-promotion"
				data-delete-url="{{ route('admin.promotions.destroy', $promotion) }}"
				title="Delete"
			>
				<i class="icon-base ri ri-delete-bin-line"></i>
			</button>
		</td>
	</tr>
@empty
	<tr>
		<td colspan="7" class="text-center py-4">No promo codes yet. Click "Add New Promo Code" to create one.</td>
	</tr>
@endforelse
