@include('../layouts.header')
	<body>
		<section class="body">
			@include('../layouts.pageheader')
			<div class="inner-wrapper cust-pad">
				<section role="main" class="content-body" style="margin:0px">
					<form method="post" action="{{ route('update-sales2') }}" enctype="multipart/form-data" id="addForm">
						@csrf
						<div class="row">	
							<div class="col-12 col-md-6 mb-3">								
								<section class="card">
									<header class="card-header" >
										<h2 class="card-title">Edit Sale 2 Details</h2>
									</header>

									<div class="card-body">
										<div class="row form-group mb-2">
											<div class="col-6 mb-2">
												<label class="col-form-label" >Invoice No.</label>
												<input type="text" placeholder="(Edit Invoice)" class="form-control" value="{{$pur2->prefix}}{{$pur2->Sal_inv_no}}" disabled>
												<input type="hidden" placeholder="Invoice #" class="form-control" value="{{$pur2->Sal_inv_no}}" name="pur2_id">
												<input type="hidden" id="itemCount" name="items" value="1" class="form-control">
											</div>
											<div class="col-6 mb-2">
												<label class="col-form-label" >Date</label>
												<input type="date" name="sa_date" autofocus value="{{$pur2->sa_date}}" class="form-control">
											</div>
											<div class="col-6 mb-2">
												<label class="col-form-label" >Bill Inv. No.</label>
												<input type="text" placeholder="Bill Inv. No." name="pur_ord_no" value="{{$pur2->pur_ord_no}}" class="form-control">
											</div>
											<div class="col-6 mb-3">
												<label class="col-form-label">Attachements</label>
												<input type="file" class="form-control" name="att[]" multiple accept=".zip, application/zip, application/pdf, image/png, image/jpeg">
											</div>
											<div class="col-12 mb-3">
												<label class="col-form-label">Account Name<span style="color: red;"><strong>*</strong></span></label>
												<select data-plugin-selecttwo class="form-control select2-js"  name="account_name" required>
													<option value="" disabled selected>Select Account</option>
													@foreach($coa as $key => $row)	
														<option value="{{$row->ac_code}}" {{ $pur2->account_name == $row->ac_code ? 'selected' : '' }}>{{$row->ac_name}}</option>
													@endforeach
												</select>
											</div>
									  </div>
									</div>
								</section>
							</div>

							<div class="col-12 col-md-6 mb-3">								
								<section class="card">
									<header class="card-header">
										<h2 class="card-title">Company Details</h2>
									</header>

									<div class="card-body">
										<div class="row form-group mb-2">
											<div class="col-sm-12 col-md-6 mb-3">
												<label class="col-form-label" id="accountNameLabel">
													Account Name<span style="color: red;"><strong>*</strong></span>
												</label>
											
												<!-- Toggle Enable/Disable -->
												<label 
													class="col-form-label" 
													style="cursor: pointer; color: blue; text-decoration: underline; float: right;" 
													id="edit-sale-inv"
												>
													Enable
												</label>
											
												<select 
													id="accountSelect"
													data-plugin-selecttwo 
													class="form-control select2-js" 
													disabled
												>
													<option value="" disabled selected>Select Account</option>
													@foreach($coa2 as $key => $row)	
														<option value="{{$row->ac_code}}" {{ $pur2->company_name == $row->ac_code ? 'selected' : '' }}>
															{{$row->ac_name}}
														</option>
													@endforeach
												</select>
											</div>
											<div class="col-sm-3 col-md-6 mb-2">
												<label class="col-form-label" >Name of Person</label>
												<input type="text" placeholder="Name of Person" name="Cash_pur_name" value="{{$pur2->Cash_name}}" class="form-control">
											</div>
											<div class="col-sm-12 col-md-6 mb-2">
												<label class="col-form-label" >Purchase Inv. No.</label>
												<input type="text" placeholder="Purchase Inv. No." value="{{$pur2->pur_against}}"  disabled class="form-control">
												<input type="hidden" name="sales_against" value="{{$pur2->pur_against}}"  class="form-control">
												<input type="hidden" name="disp_account_name" value="{{$pur2->company_name}}" id="dispAccountName" class="form-control">
											</div>

											<div class="col-sm-3 col-md-6 mb-2">
												<label class="col-form-label" >Person Address</label>
												<input type="text" placeholder="Person Address" name="cash_Pur_address" value="{{$pur2->cash_Pur_address}}" class="form-control">
											</div>

											<div class="col-12 mb-12">
												<label class="col-form-label">Remarks</label>
												<textarea rows="2" cols="50" name="Sales_Remarks" id="Sales_Remarks"  placeholder="Remarks" class="form-control cust-textarea">{{$pur2->Sales_Remarks}}</textarea>
											</div>	

									  </div>
									</div>
								</section>
							</div>

							<div class="col-12 mb-3">
								<section class="card">
									<header class="card-header">
										<div class="card-actions">
											<button type="button" class="btn btn-primary" onclick="addNewRow_btn()"> <i class="fas fa-plus"></i> Add New Row </button>
										</div>
										<h2 class="card-title">Edit Sale 2 Invoice Details</h2>
									</header>
									<div class="card-body" style="overflow-x:auto;min-height:450px;max-height:450px;overflow-y:auto">
										<table class="table table-bordered table-striped mb-0" id="myTable" >
											<thead>
												<tr>
													<th width="7%">Code<span style="color: red;"><strong>*</strong></span></th>
													<th width="20%">Item Name<span style="color: red;"><strong>*</strong></span></th>
													<th width="20%">Remarks</th>
													<th width="7%">Qty<span style="color: red;"><strong>*</strong></span></th>
													<th width="7.5%">Price/Unit<span style="color: red;"><strong>*</strong></span></th>
													<th width="7%">Len<span style="color: red;"><strong>*</strong></span></th>
													<th width="7%">%<span style="color: red;"><strong>*</strong></span></th>
													<th width="7%">Weight</th>
													<th width="7%">Amount</th>
													<th width="7%">Price Date</th>
													<th width=""></th>
												</tr>
											</thead>
											<tbody id="Purchase2Table">
												@foreach ($pur2_item as $pur2_key => $pur2_items)
													<tr>
														<td>
															<input type="text" class="form-control" name="item_cod[]" id="item_cod{{$pur2_key+1}}" value="{{$pur2_items->item_cod}}" onchange="getItemDetails({{$pur2_key+1}},1)" required>
														</td>
														<td>
															<select data-plugin-selecttwo class="form-control select2-js"  id="item_name{{$pur2_key+1}}" name="item_name[]" onchange="getItemDetails({{$pur2_key+1}},2)" required>
																<option value="" selected disabled>Select Item</option>
																@foreach($items as $key => $row)	
																	<option value="{{$row->it_cod}}" {{ $pur2_items->item_cod == $row->it_cod ? 'selected' : '' }}>{{$row->item_name}}</option>
																@endforeach
															</select>													
														</td>
														<td>
															<input type="text" class="form-control" id="remarks{{$pur2_key+1}}" value="{{$pur2_items->remarks}}" name="remarks[]">
														</td>	
														<td>
															<input type="number" class="form-control" name="pur2_qty2[]" id="pur2_qty2_{{$pur2_key+1}}" onchange="CalculateRowWeight({{$pur2_key+1}})" value="{{$pur2_items->Sales_qty2}}" step="any" required>
														</td>
														<td>
															<input type="number" class="form-control" name="pur2_per_unit[]" onchange="rowTotal({{$pur2_key+1}})" id="pur2_per_unit{{$pur2_key+1}}" value="{{$pur2_items->sales_price}}" step="any" required>
														</td>
														<td>
															<input type="number" class="form-control" name="pur2_len[]" id="pur2_len{{$pur2_key+1}}" onchange="rowTotal({{$pur2_key+1}})" value="{{$pur2_items->length}}" step="any" required>
														</td>
														<td>
															<input type="number" class="form-control" name="pur2_percentage[]" id="pur2_percentage{{$pur2_key+1}}" onchange="rowTotal({{$pur2_key+1}})" value="{{$pur2_items->discount}}" step="any" required>
															<input type="hidden" class="form-control" name="weight_per_piece[]" id="weight_per_piece{{$pur2_key+1}}" onchange="CalculateRowWeight({{$pur2_key+1}})" value="{{$pur2_items->weight_pc}}" step="any" required>
														</td>
														<td>
															<input type="number" class="form-control" id="pur2_qty{{$pur2_key+1}}" step="any" value="{{$pur2_items->weight_pc * $pur2_items->Sales_qty2}}" required disabled>
															<input type="hidden" class="form-control" name="pur2_qty[]" id="pur2_qty_show{{$pur2_key+1}}" value="{{$pur2_items->weight_pc * $pur2_items->Sales_qty2}}"  step="any" required>
														</td>
														<td>
															<input type="number" class="form-control" id="amount{{$pur2_key+1}}" onchange="tableTotal()" value="{{(($pur2_items->Sales_qty2 * $pur2_items->sales_price)+(($pur2_items->Sales_qty2 * $pur2_items->sales_price) * ($pur2_items->discount/100))) * $pur2_items->length}}" required step="any" disabled>
														</td>
														<td>
															<input type="date" class="form-control" disabled id="pur2_price_date{{$pur2_key+1}}" value="{{$pur2_items->rat_dat}}">
															<input type="hidden" class="form-control" name="pur2_price_date[]" id="pur2_price_date_show{{$pur2_key+1}}" value="{{$pur2_items->rat_dat}}">
														</td>

														<td style="vertical-align: middle;">
															<button type="button" onclick="removeRow(this)" class="btn btn-danger" tabindex="1"><i class="fas fa-times"></i></button>
														</td>
													</tr>
												@endforeach
											</tbody>
										</table>
									</div>

									<footer class="card-footer" >
										<div class="row">
											<div class="row form-group mb-3">
												<div class="col-6 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Total Amount</label>
													<input type="text" id="totalAmount" name="totalAmount" placeholder="Total Amount" class="form-control" disabled>
												</div>

												<div class="col-6 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Total Weight</label>
													<input type="text" id="total_weight" placeholder="Total Weight" class="form-control" disabled>
												</div>

												<div class="col-6 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Total Quantity</label>
													<input type="text" id="total_quantity" placeholder="Total Quantity" class="form-control" disabled>
												</div>

												<div class="col-6 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Conveyance Charges</label>
													<input type="number" step="any" id="convance_charges"  required onchange="netTotal()" value="{{$pur2->ConvanceCharges ?? 0}}"  name="ConvanceCharges"  placeholder="Conveyance Charges" class="form-control">
												</div>

												<div class="col-6 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Labour Charges</label>
													<input type="number" step="any" id="labour_charges"  required onchange="netTotal()" value="{{$pur2->LaborCharges ?? 0}}"  name="LaborCharges" placeholder="Labour Charges" class="form-control">
												</div>

												<div class="col-12 col-md-2 pb-sm-3 pb-md-0">
													<label class="col-form-label">Bill Discount </label>
													<div class="row">
														<div class="col-8">
															<input type="number" step="any" id="bill_discount" required onchange="netTotal()" value="{{$pur2->Bill_discount ?? 0}}"  name="Bill_discount" placeholder="Bill Discount" class="form-control">
														</div>
														<div class="col-4">
															<input type="text" id="bill_perc" class="form-control" placeholder="0%" disabled>
														</div>
													</div>
												</div>

												<div class="col-12 col-md-12 pb-sm-3 pb-md-0 text-end">
													<h3 class="font-weight-bold mt-3 mb-0 text-5 text-primary">Net Amount</h3>
													<span>
														<strong class="text-4 text-primary">PKR <span id="netTotal" class="text-4 text-danger">0.00 </span></strong>
													</span>
												</div>
											</div>
										</div>
									</footer>
									<footer class="card-footer">
										<div class="row form-group mb-2">
											<div class="text-end">
												<button type="button" class="btn btn-danger mt-2"  onclick="window.location='{{ route('all-sale2invoices-paginate') }}'"> <i class="fas fa-trash"></i> Discard Changes</button>
												<button type="submit" class="btn btn-primary mt-2" id="submitBtn"> <i class="fas fa-save"></i> Update Invoice</button>
											</div>
										</div>
									</footer>
								</section>
							</div>

						</div>
					</form>
				</section>
			</div>
		</section>
		@include('../layouts.footerlinks')

<template id="itemOptions">
	<option value="" disabled selected>Select Item</option>
	@foreach($items as $key => $row)
		<option value="{{$row->it_cod}}">{{$row->item_name}}</option>
	@endforeach
</template>
<script>
	var index = 1;

	$(document).ready(function() {
		$(window).keydown(function(event){
			// Textarea mein Enter (nayi line) chalne do
			if (event.keyCode === 13 && event.target.tagName !== 'TEXTAREA') {
				event.preventDefault();
				return false;
			}
		});

		index = $('#Purchase2Table tr').length + 1;
		if (!$('#Purchase2Table tr').length) addRow();
		tableTotal(); // totals aur discount % load par

		// Validation se pehle khali rows hata do
		$('#submitBtn').on('click', function() {
			$('#Purchase2Table tr').each(function() {
				var blank = !$(this).find('input[name="item_cod[]"]').val() && !$(this).find('select[name="item_name[]"]').val();
				if (blank && $('#Purchase2Table tr').length > 1) $(this).remove();
			});
			tableTotal();
		});

		$('#addForm').on('submit', function() {
			$('#submitBtn').prop('disabled', true); // double submit na ho
		});

		// Company account Enable / Disable
		var $select = $('#accountSelect');

		$('#edit-sale-inv').on('click', function() {
			var enable = $select.prop('disabled');
			$select.prop('disabled', !enable).select2();
			$('#accountNameLabel').toggleClass('blue-label', enable);
			$(this).text(enable ? 'Disable' : 'Enable');
		});

		$select.on('change', function() {
			$('#dispAccountName').val($(this).val());
		});
	});

	// purani rows ke qty field isay call karte hain
	function CalculateRowWeight(i) {
		rowTotal(i);
	}

	// Nayi row
	function addRow() {
		var i = index++;

		var row = $('<tr>' +
			'<td><input type="text" class="form-control" name="item_cod[]" id="item_cod'+i+'" onchange="getItemDetails('+i+',1)" required></td>' +
			'<td><select data-plugin-selecttwo class="form-control select2-js" name="item_name[]" id="item_name'+i+'" onchange="getItemDetails('+i+',2)" required>' + $('#itemOptions').html() + '</select></td>' +
			'<td><input type="text" class="form-control" name="remarks[]" id="remarks'+i+'"></td>' +
			'<td><input type="number" class="form-control" name="pur2_qty2[]" id="pur2_qty2_'+i+'" onchange="rowTotal('+i+')" step="any" required></td>' +
			'<td><input type="number" class="form-control" name="pur2_per_unit[]" id="pur2_per_unit'+i+'" onchange="rowTotal('+i+')" step="any" required></td>' +
			'<td><input type="number" class="form-control" name="pur2_len[]" id="pur2_len'+i+'" onchange="rowTotal('+i+')" step="any" required></td>' +
			'<td><input type="number" class="form-control" name="pur2_percentage[]" id="pur2_percentage'+i+'" onchange="rowTotal('+i+')" step="any" required>' +
				'<input type="hidden" name="weight_per_piece[]" id="weight_per_piece'+i+'" onchange="rowTotal('+i+')"></td>' +
			'<td><input type="number" class="form-control" id="pur2_qty'+i+'" disabled>' +
				'<input type="hidden" name="pur2_qty[]" id="pur2_qty_show'+i+'"></td>' +
			'<td><input type="number" class="form-control" id="amount'+i+'" disabled></td>' +
			'<td><input type="date" class="form-control" id="pur2_price_date'+i+'" disabled>' +
				'<input type="hidden" name="pur2_price_date[]" id="pur2_price_date_show'+i+'"></td>' +
			'<td style="vertical-align: middle;"><button type="button" onclick="removeRow(this)" class="btn btn-danger" tabindex="1"><i class="fas fa-times"></i></button>' +
			'</td></tr>');

		$('#Purchase2Table').append(row);

		$('#pur2_len'+i).val(20);
		$('#pur2_qty2_'+i+', #pur2_per_unit'+i+', #pur2_percentage'+i+', #weight_per_piece'+i).val(0);

		$('#item_name'+i).select2();
		rowTotal(i);
		return i;
	}

	function removeRow(button) {
		if (!confirm("Are you sure you want to remove this row?")) return;
		if ($('#Purchase2Table tr').length > 1) {
			$(button).closest('tr').remove();
		}
		tableTotal();
	}

	function addNewRow() {
		var last = $('#Purchase2Table tr:last');
		if (!last.length || last.find('select').val()) {
			addRow();
		}
	}

	function addNewRow_btn() {
		addNewRow();
		$('#Purchase2Table tr:last input[name="item_cod[]"]').focus();
	}

	function getItemDetails(row_no, option) {
		var itemId = $((option == 1 ? '#item_cod' : '#item_name') + row_no).val();
		if (!itemId) return;

		$.ajax({
			type: "GET",
			url: "/item2/detail",
			data: {id: itemId},
			success: function(result) {
				if (!result || !result.length) {
					alert("Item not found");
					$('#item_cod'+row_no).val('').focus();
					$('#item_name'+row_no).val('').select2();
					$('#remarks'+row_no+', #pur2_price_date'+row_no+', #pur2_price_date_show'+row_no).val('');
					$('#pur2_per_unit'+row_no+', #weight_per_piece'+row_no).val(0);
					rowTotal(row_no);
					return;
				}
				$('#item_cod'+row_no).val(result[0]['it_cod']);
				$('#item_name'+row_no).val(result[0]['it_cod']).select2();
				$('#remarks'+row_no).val(result[0]['item_remark']);
				$('#pur2_per_unit'+row_no).val(result[0]['sales_price']);
				$('#pur2_price_date'+row_no+', #pur2_price_date_show'+row_no).val(result[0]['sale_rate_date']);
				$('#weight_per_piece'+row_no).val(result[0]['weight']);
				rowTotal(row_no);

				// Nayi row sirf tab jab aakhri row bhari ho
				if ($('#item_cod'+row_no).closest('tr').is(':last-child')) {
					addNewRow();
				}
			},
			error: function() {
				alert("error");
			}
		});
	}

	function rowTotal(i) {
		var qty = parseFloat($('#pur2_qty2_'+i).val()) || 0;
		var price = parseFloat($('#pur2_per_unit'+i).val()) || 0;
		var percent = parseFloat($('#pur2_percentage'+i).val()) || 0;
		var length = parseFloat($('#pur2_len'+i).val()) || 0;
		var weightPc = parseFloat($('#weight_per_piece'+i).val()) || 0;

		var amount = ((qty * price) + ((qty * price) * (percent / 100))) * length;
		var weight = Number((qty * weightPc).toFixed(3));

		$('#amount'+i).val(amount.toFixed(2));
		$('#pur2_qty'+i+', #pur2_qty_show'+i).val(weight);

		tableTotal();
	}

	function tableTotal() {
		var totalAmount = 0, totalWeight = 0, totalQuantity = 0;

		$('#Purchase2Table tr').each(function() {
			totalAmount += Number($(this.cells[8]).find('input').val());
			totalWeight += Number($(this.cells[7]).find('input').val());
			totalQuantity += Number($(this.cells[3]).find('input').val());
		});

		$('#totalAmount').val(totalAmount.toFixed());
		$('#total_weight').val(Number(totalWeight.toFixed(3)));
		$('#total_quantity').val(totalQuantity);
		$('#itemCount').val($('#Purchase2Table tr').length);
		netTotal();
	}

	function netTotal() {
		var total = Number($('#totalAmount').val());
		var conveyance = Number($('#convance_charges').val());
		var labour = Number($('#labour_charges').val());
		var discount = Number($('#bill_discount').val());

		var net = (total + conveyance + labour - discount).toFixed(0);
		$('#netTotal').text(net.replace(/\B(?=(\d{3})+(?!\d))/g, ","));
		$('#bill_perc').val((total ? Number(((discount / total) * 100).toFixed(2)) : 0) + ' %');
	}
</script>
	</body>
</html>